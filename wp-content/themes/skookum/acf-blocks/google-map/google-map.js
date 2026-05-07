(g=>{var h,a,k,p="The Google Maps JavaScript API",c="google",l="importLibrary",q="__ib__",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement("script"));e.set("libraries",[...r]+"");for(k in g)e.set(k.replace(/[A-Z]/g,t=>"_"+t[0].toLowerCase()),g[k]);e.set("callback",c+".maps."+q);a.src=`https://maps.${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+" could not load."));a.nonce=m.querySelector("script[nonce]")?.nonce||"";m.head.append(a)}));d[l]?console.warn(p+" only loads once. Ignoring:",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})({
    key: "AIzaSyBJvLTHZ24Yzq26RMfpZ9e8BeSuyftIUWs",
    v: "weekly",
    // Use the 'v' parameter to indicate the version to use (weekly, beta, alpha, etc.).
    // Add other bootstrap parameters as needed, using camel case.
  });

// Initialize and add the map
let map;

async function initMap() {

	// Request needed libraries.
	const { Map, InfoWindow } = await google.maps.importLibrary("maps");
	const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");

	// Map options
	const options = { 
		zoom: 13,
		center: { lat: 45.5152, lng: -122.6784 },
		mapId: "DEMO_MAP_ID",
	};

	// The map, centered at Portland
	map = new Map(document.getElementById("googleMap"), options);

	const defaultMarkers = [
		{
			lat: 45.5152, 
			lng: -122.6784,
			title: "Portland, OR",
			description: "The largest city in Oregon, known for its parks, bridges, and eco-friendliness."
		},
		{ 
			lat: 45.5236, 
			lng: -122.6750, 
			title: "Downtown Portland", 
			description: "Known for its vibrant culture and arts scene." 
		},
		{ 
			lat: 45.5051, 
			lng: -122.6750, 
			title: "Pearl District", 
			description: "A trendy neighborhood with art galleries and boutiques."
		}
	];

	function addMarker(location, title, description) {
		const marker = new AdvancedMarkerElement({
			map: map,
			position: location,
			title: title,
		});
		// Attach custom properties to the marker
		marker.desc = description;

		let infoWindow = new InfoWindow();
	
		marker.addListener("click", function() {
			infoWindow.setContent(`<h1>${this.title}</h1><p>${this.desc}</p>`);
			infoWindow.open(map, this);
		});
	}

	defaultMarkers.forEach(props => {
		addMarker(
			{ lat: props.lat, lng: props.lng },
			props.title,
			props.description
		);
	});
}

initMap();
