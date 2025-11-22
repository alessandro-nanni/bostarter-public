function aggiungiRigaSkill() {
    const container = document.getElementById("skillsContainer");
    const firstRow = container.querySelector(".skillRow");
    const newRow = firstRow.cloneNode(true);
    container.appendChild(newRow);
}