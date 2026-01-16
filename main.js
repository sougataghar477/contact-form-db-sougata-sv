async function submitForm(event){
    event.preventDefault();
    let data = new FormData(event.target);
    const response = await fetch("/handler.php", {
    method: "POST",
    body: data
  });
  let returnedData = await response.json();
  alert(returnedData.message);
}