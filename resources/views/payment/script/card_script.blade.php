<script>
    function is_number(s) {
        var isWhole_re = /^\s*\d+\s*$/;
        return String(s).search(isWhole_re) != -1
    }
    function prettyCardNumber(s) {
        return s.replace(/\-/g, '').replace(/ /g, "");
    }
    function checkCreditCard(r, e) {
        var i = new Array;
        i[0] = { name: "Visa", length: "13,16,19", prefixes: "4", checkdigit: !0 };
        i[1] = { name: "MasterCard", length: "16", prefixes: "51,52,53,54,55", prefixRanges: "2221-2720", checkdigit: !0 };
        i[2] = { name: "DinersClub", length: "14,16", prefixes: "36,38,300,301,302,303,304,305,54,55", checkdigit: !0 };
        i[3] = { name: "AmEx", length: "15", prefixes: "34,37", checkdigit: !0 };
        i[4] = { name: "Discover", length: "16", prefixes: "6011,65", prefixRanges: "622126-622925,644-649", checkdigit: !0 };
        i[5] = { name: "JCB", length: "16", prefixRanges: "3528-3589", checkdigit: !0 };
        i[6] = { name: "Maestro", length: "12,13,14,15,16,18,19", prefixes: "5018,5020,5038,6304,6759,6761,6762,6763", checkdigit: !0 };
        i[7] = { name: "VisaElectron", length: "16", prefixes: "4026,417500,4508,4844,4913,4917", checkdigit: !0 };
        for (var c = -1, t = 0; t < i.length; t++) if (e.toLowerCase() == i[t].name.toLowerCase()) { c = t; break; }
        if (-1 == c) return ccErrorNo = 0, !1;
        if (0 == r.length) return ccErrorNo = 1, !1;
        var n = r.replace(/\s/g, "");
        if (!/^[0-9]{13,19}$/.exec(n)) return ccErrorNo = 2, !1;
        if (i[c].checkdigit) {
            var a, o = 0, s = 1;
            for (t = n.length - 1; t >= 0; t--) (a = Number(n.charAt(t)) * s) > 9 && (o += 1, a -= 10), o += a, s = 1 == s ? 2 : 1;
            if (o % 10 != 0) return ccErrorNo = 3, !1;
        }
        if ("5490997771092064" == n) return ccErrorNo = 5, !1;
        var h = !1, g = !1, d, f, prefixRanges = i[c].prefixRanges;
        if (i[c].prefixes) {
            for (d = i[c].prefixes.split(","), t = 0; t < d.length; t++) if (new RegExp("^" + d[t]).test(n)) { g = !0; break; }
        }
        if (!g && prefixRanges) {
            for (d = prefixRanges.split(","), t = 0; t < d.length; t++) {
                var rangePart = d[t].split("-"), start = parseInt(rangePart[0], 10), end = parseInt(rangePart[1], 10), len = rangePart[0].length, val = parseInt(n.substring(0, len), 10);
                if (n.length >= len && val >= start && val <= end) { g = !0; break; }
            }
        }
        if (!g) return ccErrorNo = 3, !1;
        for (f = i[c].length.split(","), s = 0; s < f.length; s++) if (n.length == f[s]) { h = !0; break; }
        return !!h || (ccErrorNo = 4, !1);
    }
    function checkAndMarkInputCardCVV($input) {
        var correct = false;
        if ($input.val() === '') {
        } else if (!is_number($input.val()) || (($input.val().length !== 4) && ($input.val().length !== 3))) {
        } else {
            correct = true;
        }
        return correct;
    }
</script>
