window.toggleEdit = function () {
    const fields = ["name", "email", "address", "phone", "city", "birthday", "save"];

    fields.forEach(f => {
        const text = document.getElementById(f + "Text");
        const input = document.getElementById(f + "Input");

        if (!text || !input) return;

        const hidden = input.style.display === "none";

        input.style.display = hidden ? "inline-block" : "none";
        text.style.display = hidden ? "none" : "inline-block";
    });

        const saveBtn = document.getElementById("saveBtn");
    const anyInputVisible = document.getElementById("nameInput").style.display !== "none";

    if (saveBtn) {
        saveBtn.style.display = anyInputVisible ? "inline-block" : "none";
    }
};