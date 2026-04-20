<script>
    var LValidator = {
        validEmail: function (email) {
            let re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            if(re.test(email)) {
                let username = email.split('@')[0];
                const specialCharsAtStartEnd = /^[\W_].*|.*[\W_]$/;
                const consecutiveSpecialChars = /(?:(?![_])[\W_]){2}/;
                const containsHash = /#/;
                const isInvalid = specialCharsAtStartEnd.test(username) || consecutiveSpecialChars.test(username) || containsHash.test(username);
                return !isInvalid;
            } else {
                return false;
            }
        },
        validNumber: function(str) {
            let re = /^\+?\d+(\.\d+)?$/gm;
            return re.test(str);
        },
        validInt: function(str) {
            let re = /^\+?\d+$/gm;
            return re.test(str);
        },
        validPosInt: function(str) {
            let re = /^\d+$/gm;
            return re.test(str) && str>0;
        }
    };
</script>