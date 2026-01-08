<!-- ================== BEGIN core-js ================== -->
<script src="{{ asset('admin-assets/assets/js/vendor.min.js') }}"></script>
<script src="{{ asset('admin-assets/assets/js/app.min.js') }}"></script>
<!-- ================== END core-js ================== -->

<!-- ================== BEGIN page-js ================== -->
<script src="{{ asset('admin-assets/assets/plugins/apexcharts/dist/apexcharts.min.js') }}"></script>
<script src="{{ asset('admin-assets/assets/js/demo/dashboard.demo.js') }}"></script>
<!-- ================== END page-js ================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    var toastEl = document.getElementById('successToast');
    if (toastEl) {
        var toast = new bootstrap.Toast(toastEl, {
            delay: 5000
        });
        toast.show();
    }
});
</script>
