function financeProject(projectName) {
    const url = 'finance.php?progetto=' + encodeURIComponent(projectName);
    window.location.href = url;
}

function detailsProject(projectName) {
    const url = 'details.php?progetto=' + encodeURIComponent(projectName);
    window.location.href = url;
}