<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Device Data Collection</title>
</head>
<body>
<!-- DDC Form as per WorldPay documentation -->
<form id="collectionForm" name="devicedata" method="POST" action="{{ $url }}">
    @if(!empty($bin))
    <input type="hidden" name="Bin" value="{{ $bin }}" />
    @endif
    <input type="hidden" name="JWT" value="{{ $jwt }}" />
</form>

<script>
    // Auto-submit form ngay khi DOM ready (theo tài liệu WorldPay)
    (function() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', submitForm);
        } else {
            submitForm();
        }
        
        function submitForm() {
            var form = document.getElementById('collectionForm');
            if (form) {
                form.submit();
            } else {
                console.error('DDC form not found');
            }
        }
    })();
</script>
</body>
</html>

