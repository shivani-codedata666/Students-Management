function validateForm() {
    const form = document.forms["studentForm"];
    if (!form) return true;
    let name = form["name"].value.trim();
    let email = form["email"].value.trim();
    if (name === "" || email === "") {
        alert("Name and Email must be filled out");
        return false;
    }
    return true;
}
