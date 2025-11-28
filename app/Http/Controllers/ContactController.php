<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Muestra el formulario de contacto
     */
    public function index(): View
    {
        return view('contact');
    }

    /**
     * Procesa el envío del formulario de contacto
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar los datos del formulario
        $validated = $request->validate([
            'name' => 'required|string|max:100|min:2',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:200|min:5',
            'message' => 'required|string|min:10|max:1000',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'Debe proporcionar un email válido.',
            'subject.required' => 'El asunto es obligatorio.',
            'message.required' => 'El mensaje es obligatorio.',
            'message.min' => 'El mensaje debe tener al menos 10 caracteres.',
        ]);

        try {
            // Simular envío de email (sin base de datos)
            Log::info('Formulario de contacto recibido:', $validated);
            
            return redirect()->route('contact')
                ->with('success', '¡Mensaje enviado correctamente! Te contactaremos pronto.');

        } catch (\Exception $e) {
            Log::error('Error en formulario de contacto: ' . $e->getMessage());
            
            return redirect()->route('contact')
                ->with('error', 'Hubo un problema al enviar tu mensaje. Por favor, intenta nuevamente.')
                ->withInput();
        }
    }
}
