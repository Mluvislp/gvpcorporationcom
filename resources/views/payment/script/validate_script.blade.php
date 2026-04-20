<script type="text/javascript">
    function checkAndMarkInput(input , length = 0) {
        var correct = true;
        if (input.val().trim() == '') {
            input.parent().find('.error_input').html('This field is required');
            correct = false;
        } else if (checkSpecialCharacter(input.val())) {
            input.parent().find('.error_input').html('This field contain special characters');
            correct = false;
        } else {
            if(length > 0 ){
                if (input.val().length > length) {
                    input.parent().find('.error_input').html('Data too long');
                    correct = false;
                } else {
                    input.parent().find('.error_input').html('');
                }
            }else{
                input.parent().find('.error_input').html('');
            }
        }
        return correct;
    }

    function checkSpecialCharacter(value) {
        return value.indexOf('(') != -1 || value.indexOf(')') != -1 || value.indexOf('{') != -1
            || value.indexOf('}') != -1 || value.indexOf('<') != -1 || value.indexOf('>') != -1
            || value.indexOf('\\') != -1 || value.indexOf('"') != -1 || value.indexOf(';') != -1;
    }

    function checkValidMonthAndYearCvv(cardMonth, cardYear) {
        var currentDate = new Date();
        var desiredDate = new Date(cardYear.val(), cardMonth.val(), 1);

        if (desiredDate < currentDate) {
            cardMonth.parent().find('.error_input').html('Invalid month');
            return false
        }
        return true;
    }
</script>
