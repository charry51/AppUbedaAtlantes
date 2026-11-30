<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // ─────────────────────────────────────────────
        // 1. HONEYPOT TRAMPA: campo visible-oculto "website"
        //    Si viene relleno, es un bot → descarte silencioso
        // ─────────────────────────────────────────────
        if ($request->filled('website')) {
            return back()->with('success', '¡Genial! Nos pondremos en contacto contigo muy pronto para que vengas a probar.');
        }

        // ─────────────────────────────────────────────
        // 2. TIMESTAMP FIRMADO: rechazo si envío en < 3 s
        // ─────────────────────────────────────────────
        if ($request->filled('_time')) {
            try {
                $sentAt = (int) Crypt::decryptString($request->input('_time'));
                if (time() - $sentAt < 3) {
                    return back()->with('success', '¡Genial! Nos pondremos en contacto contigo muy pronto para que vengas a probar.');
                }
            } catch (\Throwable $e) {
                // Token manipulado → descarte silencioso
                return back()->with('success', '¡Genial! Nos pondremos en contacto contigo muy pronto para que vengas a probar.');
            }
        }

        // ─────────────────────────────────────────────
        // 3. RATE LIMITER: máx. 3 envíos/hora por IP
        // ─────────────────────────────────────────────
        $rateLimiterKey = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateLimiterKey, 3)) {
            return back()->withErrors(['phone' => 'Demasiados intentos. Por favor, inténtalo más tarde o escríbenos directamente por WhatsApp.'])->withInput();
        }
        RateLimiter::hit($rateLimiterKey, 3600);

        // ─────────────────────────────────────────────
        // 4. VALIDACIÓN ESTÁNDAR
        // ─────────────────────────────────────────────
        $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'age'           => 'nullable|integer|min:5|max:99',
            'team_interest' => 'nullable|in:Senior Femenino,Senior Masculino,Categorías Inferiores,Patrocinio / Empresa,No lo sé / Otro',
        ]);

        $name    = trim($request->name);
        $phone   = $request->phone;
        $message = trim($request->message ?? '');

        // ─────────────────────────────────────────────
        // 5. FILTRO SPAM COMERCIAL (URLs + palabras clave)
        // ─────────────────────────────────────────────
        if ($this->isCommercialSpam($name, $message)) {
            // Descarte silencioso: el bot cree que tuvo éxito
            return back()->with('success', '¡Genial! Nos pondremos en contacto contigo muy pronto para que vengas a probar.');
        }

        // ─────────────────────────────────────────────
        // 6. VALIDACIÓN DE TELÉFONO (mínimo 9 dígitos reales)
        // ─────────────────────────────────────────────
        if (!$this->isValidPhone($phone)) {
            return back()
                ->withErrors(['phone' => 'El teléfono no parece válido. Introduce un número de móvil real (mínimo 9 dígitos).'])
                ->withInput();
        }

        // ─────────────────────────────────────────────
        // 7. GUARDAR CONTACTO LEGÍTIMO
        // ─────────────────────────────────────────────
        $contact = new Contact();
        $contact->name          = $name;
        $contact->phone         = $phone;
        $contact->age           = $request->age;
        $contact->has_experience = $request->has('has_experience');
        $contact->team_interest = $request->input('team_interest', 'No especificado');
        $contact->message       = $message;
        $contact->save();

        // ─────────────────────────────────────────────
        // 8. NOTIFICACIONES (envueltas en try/catch para nunca romper el formulario)
        // ─────────────────────────────────────────────
        try {
            $this->notifyTelegram($contact);
        } catch (\Throwable $e) {
            Log::warning('Telegram notification failed', ['error' => $e->getMessage(), 'contact_id' => $contact->id]);
        }

        try {
            $this->notifyEmail($contact);
        } catch (\Throwable $e) {
            Log::warning('Email notification failed', ['error' => $e->getMessage(), 'contact_id' => $contact->id]);
        }

        return back()->with('success', '¡Genial! Nos pondremos en contacto contigo muy pronto para que vengas a probar. 🏉');
    }

    // ──────────────────────────────────────────────────────────────
    // HELPERS PRIVADOS
    // ──────────────────────────────────────────────────────────────

    /**
     * Detecta spam comercial por URLs y palabras clave típicas de SEO/marketing.
     */
    private function isCommercialSpam(string $name, string $message): bool
    {
        $combined = strtolower($name . ' ' . $message);

        // Detectar URLs o marcado HTML
        $urlPatterns = ['http://', 'https://', 'www.', '[url=', '<a href', 'href=', '.com/', '.es/', '.net/', '.org/'];
        foreach ($urlPatterns as $pattern) {
            if (str_contains($combined, $pattern)) {
                return true;
            }
        }

        // Palabras clave de spam comercial en español e inglés
        $spamKeywords = [
            'seo', 'backlink', 'posicionamiento web', 'marketing digital', 'diseño web',
            'web design', 'tráfico web', 'web traffic', 'traffic web', 'crypto', 'bitcoin',
            'casino', 'loan', 'préstamo', 'crédito rápido', 'venta de', 'aumenta tus ventas',
            'lead generation', 'guest post', 'colaboración comercial', 'te ofrecemos',
            'nuestros servicios de', 'ranking google', 'posición en google', 'visitas web',
            'link building', 'presencia online', 'estrategia digital', 'visibilidad online',
            'redes sociales para', 'instagram followers', 'comprar seguidores',
        ];
        foreach ($spamKeywords as $keyword) {
            if (str_contains($combined, $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Valida que el teléfono tenga al menos 9 dígitos y no sea un patrón repetitivo/falso.
     */
    private function isValidPhone(string $phone): bool
    {
        $digits = preg_replace('/\D/', '', $phone);

        // Mínimo 9 dígitos
        if (strlen($digits) < 9) {
            return false;
        }

        // Patrones repetitivos tipo 000000000, 111111111, etc.
        if (preg_match('/^(\d)\1{8,}$/', $digits)) {
            return false;
        }

        // Secuencias falsas conocidas
        $fakeNumbers = ['123456789', '987654321', '000000000', '111111111', '999999999'];
        $last9 = substr($digits, -9);
        if (in_array($last9, $fakeNumbers)) {
            return false;
        }

        return true;
    }

    /**
     * Envía notificación por Telegram Bot.
     */
    private function notifyTelegram(Contact $contact): void
    {
        $token  = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (empty($token) || empty($chatId)) {
            return;
        }

        // Preparar enlace WhatsApp
        $digits  = preg_replace('/\D/', '', $contact->phone);
        $waPhone = (strlen($digits) === 9) ? '34' . $digits : $digits;
        $waText  = urlencode("Hola {$contact->name}, te escribimos desde el Úbeda Atlantes Rugby Club respecto a tu consulta sobre {$contact->team_interest}.");
        $waLink  = "https://wa.me/{$waPhone}?text={$waText}";

        $experience = $contact->has_experience ? '✅ Sí tiene experiencia' : '❌ Sin experiencia';
        $edad       = $contact->age ? $contact->age . ' años' : 'No indicada';

        $text = "🏉 <b>NUEVO RECLUTA - Úbeda Atlantes</b>\n\n"
            . "👤 <b>Nombre:</b> {$contact->name}\n"
            . "📱 <b>Teléfono:</b> {$contact->phone}\n"
            . "🎂 <b>Edad:</b> {$edad}\n"
            . "🏆 <b>Equipo:</b> {$contact->team_interest}\n"
            . "💪 <b>Experiencia:</b> {$experience}\n"
            . (filled($contact->message) ? "💬 <b>Mensaje:</b> {$contact->message}\n" : '')
            . "\n<a href=\"{$waLink}\">📲 Responder por WhatsApp</a>";

        Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id'    => $chatId,
            'parse_mode' => 'HTML',
            'text'       => $text,
            'disable_web_page_preview' => true,
        ]);
    }

    /**
     * Envía notificación por email de respaldo al administrador.
     */
    private function notifyEmail(Contact $contact): void
    {
        $adminEmail = config('services.admin.notification_email');

        if (empty($adminEmail)) {
            return;
        }

        $digits  = preg_replace('/\D/', '', $contact->phone);
        $waPhone = (strlen($digits) === 9) ? '34' . $digits : $digits;
        $waLink  = "https://wa.me/{$waPhone}";
        $adminLink = url('/admin/contacts');

        $experience = $contact->has_experience ? 'Sí tiene experiencia' : 'Sin experiencia previa';
        $edad       = $contact->age ? $contact->age . ' años' : 'No indicada';

        $body = "Nuevo recluta en el formulario de Úbeda Atlantes Rugby Club:\n\n"
            . "Nombre: {$contact->name}\n"
            . "Teléfono: {$contact->phone}\n"
            . "Edad: {$edad}\n"
            . "Equipo de interés: {$contact->team_interest}\n"
            . "Experiencia: {$experience}\n"
            . (filled($contact->message) ? "Mensaje: {$contact->message}\n" : '')
            . "\nWhatsApp directo: {$waLink}\n"
            . "Ver en panel: {$adminLink}";

        Mail::raw($body, function ($msg) use ($adminEmail, $contact) {
            $msg->to($adminEmail)
                ->subject("🏉 Nuevo recluta: {$contact->name} ({$contact->team_interest})");
        });
    }
}
