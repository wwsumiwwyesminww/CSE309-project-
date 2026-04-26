//Nusrat Jahan Sumaya, ID:2110096, section 03


document.addEventListener("DOMContentLoaded", function () {
  document.getElementById("serviceForm").addEventListener("submit", function(event) {
    event.preventDefault();

    const formData = {
    location: document.getElementById("location").value,
    phone: document.getElementById("phone").value,
    service: document.getElementById("service").value,
    serviceType: document.getElementById("serviceType").value,
    description: document.getElementById("description").value,
    time: document.getElementById("time").value,
    room: document.getElementById("room").value
  };

//  Severity analysis for "Others"
    
    let severity = "Low";
    if (formData.serviceType === "Emergency" || formData.time === "30min") {
      severity = "High";
    } else if (formData.time === "1hr") {
      severity = "Medium";
    } 
    // Attach severity to the saved data
    formData.severity = severity;


// saved on local Storage
    localStorage.setItem("requestData", JSON.stringify(formData));

    // Redirect based on service

  const service = formData.service.trim();

  if (service === "Fire") {
    window.location.href = "fire.html";
  }
  else if (service === "Helping hand/ Maid") {
    window.location.href = "maid.html";
  }

    
  });
});


