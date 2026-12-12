{{-- Same button spinner as the Sign In page, for forms with id="auth-form". --}}
<style>
.btn-spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    vertical-align: text-bottom;
    border: 0.15em solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: btn-spinner-animation .75s linear infinite;
}
@keyframes btn-spinner-animation {
    to { transform: rotate(360deg); }
}
</style>

<script>
document.getElementById('auth-form').addEventListener('submit', function () {
    const btn  = document.getElementById('auth-submit-btn');
    const text = document.getElementById('btn-text');
    const icon = document.getElementById('btn-icon');
    if (!btn) return;
    // Disable after the submit has started so the form still sends.
    setTimeout(() => { btn.disabled = true; }, 0);
    if (text) text.textContent = @json($loadingText ?? 'Please wait...');
    if (icon) icon.className = 'btn-spinner';
});
</script>
