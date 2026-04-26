// Sahida Yesmin Sumi, ID: 2110727, Section-03
//-----------------------------------------------

document.addEventListener("DOMContentLoaded", function () {
  document.querySelector("button[type='submit']").addEventListener("click", function(event) {
    event.preventDefault();

    // Get severity inputs
    const urgency = document.getElementById("urgency").value;
    const taskType = document.getElementById("taskType").value;
   

    let severity = "Low";

    if (urgency === "High" && taskType === "Elderly Care") {
    severity = "Moderate";
    } 
    else if (
    urgency === "Moderate" ||
    taskType === "Childcare" ||
    taskType === "Cooking" ||
    taskType === "Cleaning"
    ) {
    severity = "Low";
    }

    // Get general form data from localStorage
    let requestData = JSON.parse(localStorage.getItem("requestData")) || {};
    requestData.severity = severity;

    
    // Add safety guidance
    requestData.safetyGuidance = "Ensure clear instructions are given to the service provider and supervise initial tasks for safety.";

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
