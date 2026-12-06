// Author: Tony Nguyen - Marketplace & Food Search use case
"use strict";

window.onload = function () {
    document.getElementById("food-search-form").onsubmit = validateSearch;
    document.getElementById("food-query").onkeyup = getSuggestions;
};

// JavaScript form validation
function validateSearch() {
    var query = document.getElementById("food-query").value.trim();
    var error = document.getElementById("search-error");
    var pattern = /^[A-Za-z0-9 '&-]{2,50}$/;

    if (query === "") {
        error.innerHTML = "Please type a food or restaurant name.";
        return false;
    }
    if (!pattern.test(query)) {
        error.innerHTML = "Use 2-50 letters, numbers or spaces only.";
        return false;
    }
    error.innerHTML = "";
    return true;
}

// Ajax: suggest food names from the database as the user types
function getSuggestions() {
    var query = document.getElementById("food-query").value.trim();
    var list = document.getElementById("suggestions");

    if (query.length < 2) {
        list.innerHTML = "";
        return;
    }

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState === 4 && request.status === 200) {
            showSuggestions(request.responseText);
        }
    };
    request.open("GET", "suggest.php?q=" + encodeURIComponent(query), true);
    request.send();
}

function showSuggestions(text) {
    var list = document.getElementById("suggestions");
    list.innerHTML = "";

    if (text.trim() === "") {
        list.innerHTML = "<li>No matches</li>";
        return;
    }

    var names = text.trim().split("\n");
    for (var i = 0; i < names.length; i++) {
        var item = document.createElement("li");
        item.textContent = names[i];
        item.onclick = function () {
            document.getElementById("food-query").value = this.textContent;
            list.innerHTML = "";
        };
        list.appendChild(item);
    }
}
