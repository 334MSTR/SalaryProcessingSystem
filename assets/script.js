/**
 * my vision for javascript was to use it to hide the forms from the employee, payroll and deductions table
 * javascript doesnt do any data retreval
 */

//hide forms and show only when buttons are clicked
const addButtons = document.querySelectorAll(".addnew");

addButtons.forEach(button => {
    const modal = document.getElementById(button.dataset.target);

    button.addEventListener("click", () => {
        modal.classList.remove("hidden");
    });

    const closeButton = modal.querySelector(".close-modal");

    closeButton.addEventListener("click", () => {
        modal.classList.add("hidden");
    });

    modal.addEventListener("click", (event) => {
        if (event.target === modal){
            modal.classList.add("hidden");
        }
    });
});
