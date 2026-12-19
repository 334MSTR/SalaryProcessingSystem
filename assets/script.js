/**
 * my vision for javascript was to use it to hide the forms from the employee, payroll and deductions table
 * javascript doesnt do any data retreval
 */

//hide forms and show only when buttons are clicked
const addButtons = document.querySelectorAll(".addnew");

addButtons.forEach(button => {
    button.addEventListener("click", () => {
        const targetID =button.dataset.target;
        const targetForm = document.getElementById(targetID);

        targetForm.classList.toggle("hidden");
    });
});
