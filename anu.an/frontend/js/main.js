function loadResults() {
  fetch("../backend/api/results.php")
    .then(res => res.json())
    .then(data => {
      document.getElementById("output").innerHTML =
        "<pre>" + JSON.stringify(data, null, 2) + "</pre>";
    });
}

function loadParties() {
  fetch("../backend/api/parties.php")
    .then(res => res.json())
    .then(data => {
      document.getElementById("partyData").innerHTML =
        "<pre>" + JSON.stringify(data, null, 2) + "</pre>";
    });
}

function loadDemographics() {
  fetch("../backend/api/demographics.php")
    .then(res => res.json())
    .then(data => {
      document.getElementById("demo").innerHTML =
        "<pre>" + JSON.stringify(data, null, 2) + "</pre>";
    });
}
