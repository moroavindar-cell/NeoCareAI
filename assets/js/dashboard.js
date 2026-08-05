// ======================================
// NeoCare AI Dashboard
// ======================================

// ---------------------------
// Dashboard Counters
// ---------------------------

function animateValue(id, value){

    let element=document.getElementById(id);

    if(!element) return;

    let current=0;

    let increment=Math.ceil(value/40);

    let interval=setInterval(()=>{

        current+=increment;

        if(current>=value){

            current=value;

            clearInterval(interval);

        }

        element.innerText=current;

    },20);

}

// ---------------------------
// Load Dashboard Data
// ---------------------------

function loadDashboard(){

    fetch("api/dashboard_stats.php")

    .then(response=>response.json())

    .then(data=>{

        animateValue("totalPatients",parseInt(data.patients));

        animateValue("stablePatients",parseInt(data.stable));

        animateValue("warningPatients",parseInt(data.warning));

        animateValue("criticalPatients",parseInt(data.critical));

        animateValue("totalIncubators",parseInt(data.incubators));

    });

}

loadDashboard();

setInterval(loadDashboard,5000);

// ======================================
// Vital Signs Chart
// ======================================

const vitalCtx=document.getElementById("vitalChart");

if(vitalCtx){

new Chart(vitalCtx,{

type:"line",

data:{

labels:["00","04","08","12","16","20"],

datasets:[

{

label:"Heart Rate",

data:[120,124,121,128,126,130],

borderColor:"#2563EB",

backgroundColor:"rgba(37,99,235,.12)",

fill:true,

tension:.4

},

{

label:"Temperature",

data:[36.4,36.7,36.5,36.8,36.9,36.7],

borderColor:"#EF4444",

backgroundColor:"transparent",

tension:.4

}

]

},

options:{

responsive:true,

plugins:{

legend:{

position:"top"

}

}

}

});

}

// ======================================
// Status Chart
// ======================================

const statusCtx=document.getElementById("statusChart");

if(statusCtx){

new Chart(statusCtx,{

type:"doughnut",

data:{

labels:["Stable","Warning","Critical"],

datasets:[{

data:[18,4,2],

backgroundColor:[

"#22C55E",

"#F59E0B",

"#EF4444"

]

}]

},

options:{

plugins:{

legend:{

position:"bottom"

}

}

}

});

}