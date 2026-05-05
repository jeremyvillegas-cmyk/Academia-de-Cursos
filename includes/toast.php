<?php
/**
 * Renderiza el contenedor de toasts y emite los toasts iniciales
 * leyendo $_GET['status'] y la variable $errors (si existe).
 *
 * Variables esperadas (opcionales):
 *  - $statusMessages : array<string,string>  (mensajes de éxito por status)
 *  - $errors         : array<string,string>  (errores por campo)
 */

$initialToasts = [];

$status = $_GET['status'] ?? '';
$statusMessagesLocal = $statusMessages ?? [];

if (isset($statusMessagesLocal[$status])) {
    $initialToasts[] = [
        'variant' => 'success',
        'title'   => '¡Listo!',
        'message' => $statusMessagesLocal[$status],
    ];
}

if (!empty($errors) && is_array($errors)) {
    $generalError = $errors['_general'] ?? null;
    $fieldErrors  = array_diff_key($errors, ['_general' => true]);

    if ($generalError !== null) {
        $initialToasts[] = [
            'variant' => 'danger',
            'title'   => 'No se pudo completar la acción',
            'message' => $generalError,
            'duration' => 7000,
        ];
    }

    if (!empty($fieldErrors)) {
        $initialToasts[] = [
            'variant' => 'danger',
            'title'   => 'Revisa el formulario',
            'message' => 'Hay campos que necesitan tu atención. Te llevamos al primero.',
        ];
    }
}
?>
<div class="toast-container" id="toastContainer" role="status" aria-live="polite" aria-atomic="false"></div>

<?php if (!empty($initialToasts)): ?>
<script>
(function () {
    const initialToasts = <?= json_encode($initialToasts, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?>;
    const fire = () => {
        if (!window.Toast) {
            return setTimeout(fire, 30);
        }
        initialToasts.forEach(t => window.Toast.show(t));
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fire);
    } else {
        fire();
    }
})();
</script>
<?php endif; ?>
