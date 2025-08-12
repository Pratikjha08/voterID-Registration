function formValidation(){
    let name = document.getElementById("name").value;
    let dob = document.getElementById("date").value;
    let state = document.getElementById("state").value;
    let district = document.getElementById("district").value;
    let municipality = document.getElementById("municipality").value;
    let ward = document.getElementById("ward").value;
    if (state === "" || district === "" || municipality === "" || ward === "") {
        alert("Please select your State, District, and Municipality.");
        return false;
    }
    let nameRegex = /^[A-Za-z\s]+$/;
    if (!name.match(nameRegex)) {
        alert("Name can only contain letters and spaces.");
        return false;
    }
    let birthDate = new Date(dob);
    let today = new Date();
    let eighteenYearsAgo = new Date();
    eighteenYearsAgo.setFullYear(today.getFullYear() - 18);
    if (birthDate > eighteenYearsAgo) {
        alert("You must be at least 18 years old to register.");
        return false;
    }
    return true;
}