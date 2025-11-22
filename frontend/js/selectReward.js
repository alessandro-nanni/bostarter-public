const items = document.querySelectorAll(".rewardList li");
const rewardInput = document.getElementById("rewardInput");

items.forEach(li => {
    li.addEventListener("click", () => {
        if (li.classList.contains("selected")) {
            li.classList.remove("selected");
            rewardInput.value = "";
        } else {
            items.forEach(item => item.classList.remove("selected"));
            li.classList.add("selected");
            rewardInput.value = li.dataset.rewardId;
        }
    });
});
