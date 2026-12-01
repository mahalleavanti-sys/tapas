/**
 * Contact Form Handler for Tapas Studio
 */
function check_values() {
    var name = document.getElementById("name");
    var email = document.getElementById("email");
    var subject = document.getElementById("subject");
    var body = document.getElementById("body");
    var form = document.getElementById("contactform");

    // Remove any existing notice
    var existingNotice = document.getElementById("contact_notice");
    if (existingNotice) {
        existingNotice.parentNode.removeChild(existingNotice);
    }

    var errors = [];
    if (!name || !name.value.trim()) {
        errors.push("Please enter your name.");
        if (name) name.style.borderColor = "#e74c3c";
    } else if (name) {
        name.style.borderColor = "";
    }

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !email.value.trim() || !emailPattern.test(email.value.trim())) {
        errors.push("Please enter a valid email address.");
        if (email) email.style.borderColor = "#e74c3c";
    } else if (email) {
        email.style.borderColor = "";
    }

    if (!body || !body.value.trim()) {
        errors.push("Please enter your message.");
        if (body) body.style.borderColor = "#e74c3c";
    } else if (body) {
        body.style.borderColor = "";
    }

    var notice = document.createElement("div");
    notice.id = "contact_notice";
    notice.style.marginTop = "15px";
    notice.style.padding = "12px 18px";
    notice.style.borderRadius = "4px";
    notice.style.fontSize = "14px";
    notice.style.lineHeight = "1.5";

    if (errors.length > 0) {
        notice.style.backgroundColor = "#fde8e8";
        notice.style.color = "#c81e1e";
        notice.style.border = "1px solid #f8b4b4";
        notice.innerHTML = errors.join("<br>");
        form.appendChild(notice);
        return false;
    }

    var subjectText = (subject && subject.value.trim()) || "Inquiry from Tapas Studio";
    var bodyText = "Name: " + name.value.trim() + "\nEmail: " + email.value.trim() + "\n\nMessage:\n" + body.value.trim();

    var mailtoLink = "mailto:tapascenterindia@gmail.com"
        + "?subject=" + encodeURIComponent(subjectText)
        + "&body=" + encodeURIComponent(bodyText);

    notice.style.backgroundColor = "#def7ec";
    notice.style.color = "#03543f";
    notice.style.border = "1px solid #bcf0da";
    notice.innerHTML = "Opening your email app to send message to <strong>tapascenterindia@gmail.com</strong>...";
    form.appendChild(notice);

    setTimeout(function() {
        window.location.href = mailtoLink;
        notice.innerHTML = "Thank you for reaching out! Your email app has been opened to send your inquiry.";
        if (name) name.value = "";
        if (email) email.value = "";
        if (subject) subject.value = "";
        if (body) body.value = "";
    }, 600);

    return true;
}
