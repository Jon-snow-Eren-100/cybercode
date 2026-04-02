async function sendMessage(){

    let msg = document.getElementById("msg").value;

    if(msg.trim() === ""){
        alert("Enter question");
        return;
    }

    document.getElementById("output").innerHTML = "Thinking...";

    try{

        let response = await fetch("ai_chat.php",{
            method:"POST",
            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },
            body:"message=" + encodeURIComponent(msg)
        });

        let data = await response.json();

        if(data.candidates){
            document.getElementById("output").innerText =
                data.candidates[0].content.parts[0].text;
        }else{
            document.getElementById("output").innerText =
                "Error: " + JSON.stringify(data);
        }

    }catch(error){
        document.getElementById("output").innerText =
            "Connection error!";
    }
}