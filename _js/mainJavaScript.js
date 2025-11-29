/*function btnClick() { 
    var buttonID = document.getElementById("btnLiveProxy").id.toString(); 

    //alert(buttonID); 
    if (buttonID == "btnLiveProxy") {
        //document.location.href = "./aboutUs.html";
        window.location = "./index.php";
    }
    else if (buttonID == "btnCbseDisclosure") {
        window.location = "./cbseDisclosure.html";
    }
    else {
        console.write("Error Calling Page");
    }
}*/

function btnClickOpenNewWindow(url) {
  window.location(url);
}

//set HTML Input date to today on window load.
function setTodayDate() {
    //alert(id);
    const today = new Date();
    const year = today.getFullYear();
    let month = today.getMonth() + 1; // Month is 0-indexed
    let day = today.getDate();

    // Pad with leading zero if month/day is a single digit
    if (month < 10) {
    month = "0" + month;
    }
    if (day < 10) {
    day = "0" + day;
    }

    const formattedDate = `${year}-${month}-${day}`;
    document.getElementById("inputDate3").value = formattedDate;
}

    // Call the function when the page loads
    window.onload = setTodayDate;

