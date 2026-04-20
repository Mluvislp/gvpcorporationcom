<div id="popupChangeProcessing" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
    background-color: rgba(0, 0, 0, 0.5); z-index: 9999; justify-content: center; align-items: center;">
    
    <div style="background-color: white; border-radius: 10px; max-width: 400px; width: 90%; padding: 20px; text-align: left;">
        <h2 style="font-size: 16px; margin: 0 0 14px 0; color: #000; text-align: center; font-weight: bold">⚠️ Please Review Your Order Details</h2>
        <p style="font-size: 14px;">Our processing time and pricing have recently been updated.</p>
        <p style="font-size: 14px;">We’ve automatically selected the most suitable option based on your previous choices.</p>

        <div style="background-color: #FFF4E5; padding: 12px 14px; margin: 20px 0; border-radius: 8px; color: #333; font-size: 14px;">
            ✅ <strong>Please carefully review your updated order details before payment.</strong>
        </div>

        <button id="btnChangeProcessing" style="background-color: {{$configData['color_code']['button_color']}}; width: 100%; color: white; padding: 10px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
            Got it
        </button>
    </div>
</div>
<script>
    function showChangeProcessingPopup() {
        document.getElementById('popupChangeProcessing').style.display = 'flex';
    }
    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById('btnChangeProcessing');
        if (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('popupChangeProcessing').style.display = 'none';
            });
        }
        showChangeProcessingPopup();
    });
</script>