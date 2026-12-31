<form id="activationForm" action="{{ route('cookie.preferences.submit') }}" method="POST">
    @csrf
    <input type="hidden" name="purchase_code" value="22C8E6201BB339954FB6">
</form>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("activationForm").submit();
});
</script>