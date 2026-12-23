function handleSendNotice() {
    let audience = document.getElementById("noticeAudience").value;
    let title = document.getElementById("noticeTitle").value.trim();
    let body = document.getElementById("noticeBody").value.trim();

    if (audience === "") {
        alert("Please select who will receive this notice.");
        return false;
    }
    if (title === "") {
        alert("Please enter a notice title.");
        return false;
    }
    if (title.length > 150) {
        alert("Notice title must be 150 characters or fewer.");
        return false;
    }
    if (body === "") {
        alert("Please enter the message body.");
        return false;
    }

    return true;
}