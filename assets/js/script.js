function displayDateTime(){
    document.getElementById("date-time").innerText = new Date().toLocaleString();
}

function validateReservationForm(){
    let user_name = document.forms["reservationForm"]["user_name"].value;
    let user_email = document.forms["reservationForm"]["user_email"].value;
    if(user_name == "" || user_email == ""){
        alert("Name and email are required");
        return false;
    }
    return true;
}

function validateFleetForm(){
    let Form = document.forms["fleetForm"];
    if(Form["car_name"].value == "" || Form["car_type"].value == "" || 
       Form["seats"].value == "" || Form["price_per_day"].value == "" || 
       Form["image"].value == ""){
        alert("You must fill all field and images");
        return false;
    }
    return true;
}
