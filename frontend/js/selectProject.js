document.querySelectorAll('.project-card').forEach(card => {
    card.addEventListener('click', e => {
        if (!e.target.closest('.btn-finanzia')) {
            const projectName = card.dataset.project;
            detailsProject(projectName);
        }
    });
});