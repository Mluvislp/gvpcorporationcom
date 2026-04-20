<script>
    commands.push(function () {
        const customSelect = document.querySelector(".info__left");
        const selectedOption = customSelect.querySelector(".selected-option");
        const optionsList = customSelect.querySelector(".info__left .selected-option-dropdown");
        const optionsListItem = customSelect.querySelectorAll(".info__left ul li");
        selectedOption.addEventListener("click", function () {
            customSelect.classList.toggle("active");
        });
        optionsList.addEventListener("click", function (event) {
            if (event.target.tagName === "A") {
                selectedOption.textContent = event.target.textContent;
                customSelect.classList.remove("active");
            }
        });
        document.addEventListener("click", function (event) {
            if (!customSelect.contains(event.target)) {
                customSelect.classList.remove("active");
            }
        });
        let firstListItem = optionsList.querySelector("li.active > a");
        if(!firstListItem) {
            firstListItem = optionsList.querySelector("li > a");
        }
        selectedOption.textContent = firstListItem.textContent;

        optionsListItem.forEach((item) => {
            item.addEventListener("click", function (e) {
                e.stopPropagation();
                selectedOption.textContent = event.target.textContent;
                customSelect.classList.remove("active");
                optionsListItem.forEach(function (menuItem) {
                    menuItem.classList.remove("active");
                });
                this.classList.add("active");
            });
        });
    });
</script>