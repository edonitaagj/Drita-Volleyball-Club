$(document).ready(function() {
    $(".bliTani").click(function() {
        // Marrim vlerat përmes .attr()
        let ekipet = $(this).attr("data-ekipet");
        let dataNdeshjes = $(this).attr("data-data");
        let ora = $(this).attr("data-ora");
        let salla = $(this).attr("data-salla");
        let ylli = $(this).attr("data-ylli");
        let setetString = $(this).attr("data-setet");

        // Vendosim të dhënat bazë në modal
        $("#mEkipet").text(ekipet);
        $("#mData").text(dataNdeshjes);
        $("#mOra").text(ora);
        $("#mSalla").text(salla);
        $("#mYlli").text(ylli);

        $("#mMoti").text("Duke ngarkuar motin aktual live...");

        let sallaTekst = salla ? salla.toUpperCase() : "";

        // vlere default e lojm prishtinen nese skem naj qytet
        let koordinatat = { "LAT": 42.6629, "LON": 21.1655, "QYTETI": "Prishtinë" };

        // kontrollojm cili qytet permendet te salla
        if (sallaTekst.includes("GJILAN")) {
            koordinatat = { "LAT": 42.4689, "LON": 21.4644, "QYTETI": "Gjilan" };
        } else if (sallaTekst.includes("PEJË") || sallaTekst.includes("PEJA") || sallaTekst.includes("KARAGAÇ")) {
            koordinatat = { "LAT": 42.6591, "LON": 20.2883, "QYTETI": "Pejë" };
        } else if (sallaTekst.includes("PRISHTIN") || sallaTekst.includes("PALLATI I RINISË")) {
            koordinatat = { "LAT": 42.6629, "LON": 21.1655, "QYTETI": "Prishtinë" };
        } else if (sallaTekst.includes("FERIZAJ")) {
            koordinatat = { "LAT": 42.3703, "LON": 21.1553, "QYTETI": "Ferizaj" };
        } else if (sallaTekst.includes("THERAND") || sallaTekst.includes("SUHAREK")) {
            koordinatat = { "LAT": 42.3586, "LON": 20.8250, "QYTETI": "Therandë" };
        } else if (sallaTekst.includes("GJAKOV")) {
            koordinatat = { "LAT": 42.3844, "LON": 20.4289, "QYTETI": "Gjakovë" };
        } else if (sallaTekst.includes("SKENDERAJ") || sallaTekst.includes("SKËNDERAJ")) {
            koordinatat = { "LAT": 42.7472, "LON": 20.7892, "QYTETI": "Skenderaj" };
        } else if (sallaTekst.includes("MITROVIC") || sallaTekst.includes("MINATORI")) {
            koordinatat = { "LAT": 42.8914, "LON": 20.8660, "QYTETI": "Mitrovicë" };
        }

        // thirrja dinamike e API te motit
        fetch(`https://api.open-meteo.com/v1/forecast?latitude=${koordinatat.LAT}&longitude=${koordinatat.LON}&current_weather=true`)
            .then(response => {
                if (!response.ok) throw new Error("API nuk u përgjigj");
                return response.json();
            })
            .then(data => {
                if (data && data.current_weather) {
                    let temp = data.current_weather.temperature;
                    let wind = data.current_weather.windspeed;
                    // Shfaqim temperaturën reale dhe emrin e pastruar të qytetit ku ndodhet salla
                    $("#mMoti").html(`<span style="color: #28a745;">${temp}°C</span> | Erë: ${wind} km/h (${koordinatat.QYTETI})`);
                } else {
                    $("#mMoti").text("Të dhënat e motit nuk janë të disponueshme.");
                }
            })
            .catch(error => {
                console.error("Gabim nga Web API:", error);
                $("#mMoti").text("Dështoi lidhja me API-në e motit.");
            });

        // Ndarja e seteve
        let setet = ["-", "-", "-", "-", "-"];
        if (setetString) {
            setet = setetString.split(",");
        }

        $("#s1").text(setet[0] ? setet[0].trim() : "-"); 
        $("#s2").text(setet[1] ? setet[1].trim() : "-");
        $("#s3").text(setet[2] ? setet[2].trim() : "-"); 
        $("#s4").text(setet[3] ? setet[3].trim() : "-"); 
        $("#s5").text(setet[4] ? setet[4].trim() : "-");

        $("#Nndeshja").fadeIn(300).css("display", "flex");
    });

    $("#mbyllNdeshjen").click(function() { $("#Nndeshja").fadeOut(200); });
    
    $(window).click(function(e) {
        if ($(e.target).is("#Nndeshja")) {
            $("#Nndeshja").fadeOut(200);
        }
    });
});

function kerkoGjithçka() {
    let filter = $("#inputKerko").val().toUpperCase();
    
    $("#trupiTabeles tr").each(function() {
        $(this).toggle($(this).text().toUpperCase().indexOf(filter) > -1);
    });

    $(".katroriProd").each(function() {
        $(this).toggle($(this).find(".titulliProd").text().toUpperCase().indexOf(filter) > -1);
    });
}