import './bootstrap';

const showActionMessage = (message) => {
	let toast = document.querySelector('.toast');

	if (!toast) {
		toast = document.createElement('div');
		toast.className = 'toast';
		document.body.append(toast);
	}

	toast.innerHTML = `✓ ${message}<button aria-label="Dismiss message">×</button>`;
	toast.querySelector('button').addEventListener('click', () => toast.remove(), { once: true });
};

document.querySelectorAll('[data-action]').forEach((control) => {
	control.addEventListener('click', () => {
		const action = control.dataset.action;

		if (action === 'reports') {
			document.querySelector('[data-view="reports"]')?.click();
			return;
		}

		const messages = {
			settings: 'Settings are ready for your restaurant preferences.',
			notifications: 'You have no new notifications.',
			'add-menu': 'Menu item setup is ready to be connected to your menu catalog.',
			'invite-team': 'Team invitations are ready to be sent from the team workspace.',
			'team-menu': 'Team member actions are available from the staff workspace.',
			'revenue-details': 'Revenue details are available in the reports workspace.',
		};

		if (action === 'export-report') {
			const csv = 'Metric,Value\nToday revenue,$4286.50\nOrders,84\nAverage order value,$51.03\nTable turnover,1.8x\n';
			const link = document.createElement('a');
			link.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' }));
			link.download = 'plate-pine-report.csv';
			link.click();
			URL.revokeObjectURL(link.href);
			showActionMessage('Report downloaded.');
			return;
		}

		showActionMessage(messages[action] ?? 'Action completed.');
	});
});

document.querySelectorAll('[data-order-filter]').forEach((filter) => {
	filter.addEventListener('click', () => {
		document.querySelectorAll('[data-order-filter]').forEach((item) => item.classList.remove('selected'));
		filter.classList.add('selected');
		const selectedStatus = filter.dataset.orderFilter;
		document.querySelectorAll('[data-order-status]').forEach((order) => {
			order.hidden = selectedStatus !== 'all' && order.dataset.orderStatus !== selectedStatus;
		});
	});
});
