//creates a map with a default view
var map = L.map('map').setView([51.505, -0.09], 13);

//creates the tile layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

//attempts to get the users location
if ("geolocation" in navigator) {
    navigator.geolocation.getCurrentPosition(function(position){
        //users latitude and longitutde
        var lat = position.coords.latitude;
        var long = position.coords.longitude;

        //moves the maps view to the users location
        map.setView([lat, long], 13);
    }, function (error){
        //error checking and debugging
        console.log('Location could not be found. Error: ' + error.message);
    });
} else {
    //in case user declines to share location
    console.log("Geolocation is not supported by your browser");
}

function addSightingsMarker() {
    //gets the API
    fetch('API/sightingsJSON.php')
        .then(res => res.json())
        .then(data => {
            data.forEach(sighting => {
                // Create a custom icon using the pet photo
                var customIcon = L.divIcon({
                    html: `
            <div style="
              width: 40px;
              height: 40px;
              border-radius: 50%;
              border: 3px solid ${sighting.petStatus === 'lost' ? 'red' : 'green'};
              background-image: url('${sighting.petPhoto}');
              background-size: cover;
              background-position: center;
              box-shadow: 0 0 5px rgba(0,0,0,0.3);
            "></div>
          `,
                    iconSize: [40, 40],
                    iconAnchor: [20, 40],
                    popupAnchor: [0, -40],
                    className: 'pet-marker'
                });

                // Adds the marker to map
                L.marker([sighting.latitude, sighting.longitude], { icon: customIcon })
                    .addTo(map)
                    .bindPopup(`
            <b>${sighting.petName}</b><br>
            Status: ${sighting.petStatus}<br>
            Comment: ${sighting.comment}<br>
            Time: ${sighting.timestamp}
          `);
            });
        })
        //error sending for debugging
        .catch(error => console.error('Error loading sightings:', error));
}

addSightingsMarker();