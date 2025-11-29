function deleteProxy(proxyID) {

      if (confirm("Are you sure you want to delete this proxy? " + proxyID)) {
        // Make an AJAX request to delete the proxy
        $.ajax({
          url: "functions.php",
          type: "POST",
          data: { action: "delete", id: proxyID },
          success: function (response) {
            //alert("Proxy deleted successfully.");
            location.reload(); // Reload the page to see the changes
          },
        });
      }
}

function editProxy(proxyID, proxyDate, proxyClass, proxySection, proxySubject, proxyTeacher, proxyTime) {
  // Implement the edit functionality here
  //alert("Edit function called with ID: " + proxyID + ", Date: " + proxyDate + ", Time: " + proxyTime);
  document.getElementById("proxyID").value = proxyID; 
  document.getElementById("editFlag").value = "1"; 
  document.getElementById("inputDate3").value = proxyDate; 
  document.getElementById("inputTime3").value = proxyTime; 
  document.getElementById("inputClass3").value = proxyClass; 
  document.getElementById("inputSection3").value = proxySection; 
  document.getElementById("inputSubject3").value = proxySubject; 
  document.getElementById("inputTeacher3").value = proxyTeacher; 
}
