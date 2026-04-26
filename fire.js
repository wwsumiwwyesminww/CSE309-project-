
//Shahida Yesmin sumi, ID:2110727, Section: 3
//----------------------------------------------

document.addEventListener("DOMContentLoaded", function () {
  document.querySelector("button[type='submit']").addEventListener("click", function(event) {
    event.preventDefault();

    // Get fire severity inputs
    const smokeLevel = document.getElementById("smokeLevel").value;
    const temperature = document.getElementById("temperature").value;
    const flames = document.getElementById("flames").value;

    let severity = "Low";
    if (smokeLevel === "High" || temperature === "Critical" || flames === "Yes") {
      severity = "High";
    } else if (smokeLevel === "Moderate" || temperature === "Elevated" || flames === "NO") {
      severity = "Medium";
    }

    // Get general form data from localStorage
    let requestData = JSON.parse(localStorage.getItem("requestData")) || {};
    requestData.fireSeverity = severity;

    
    // Add safety guidance
    requestData.safetyGuidance = "Stay low to the ground, avoid inhaling smoke, and keep exits clear until help arrives.";

    // Save updated data
    localStorage.setItem("confirmationData", JSON.stringify(requestData));


     console.log("Sending data:", requestData);


    // 🔹 Save to backend instead of localStorage
    fetch("/SAFEHOM-AI/saveRequest.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(requestData)
    })
    .then(response => response.json())
    .then(data => {
      console.log("Saved to database:", data);
      // Redirect to confirmation page
      if (data.success && data.id) {
        window.location.href = "confirmation.php?id=" + data.id;
      } else {
        alert("Save failed");
      }
    })
    .catch(error => {
      console.error("Error saving request:", error);
      alert("There was a problem saving your request. Please try again.");
    });

  });
});
