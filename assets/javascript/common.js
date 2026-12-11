if (!window.location.hash) {
	let defaultAnchor = document.getElementById("start");
	if (defaultAnchor) defaultAnchor.scrollIntoView();
}

// Send a POST request (with the CSRF token) by submitting a hidden form
function postTo(url) {
	let form = document.createElement("form");
	form.method = "post";
	form.action = url;
	let token = document.createElement("input");
	token.type = "hidden";
	token.name = document.querySelector('meta[name="csrf-name"]').content;
	token.value = document.querySelector('meta[name="csrf-hash"]').content;
	form.appendChild(token);
	document.body.appendChild(form);
	form.submit();
}

// Links that change state: <a href="..." data-post>
document.addEventListener("click", function (e) {
	let link = e.target.closest("a[data-post]");
	if (link) {
		e.preventDefault();
		postTo(link.href);
	}
});
