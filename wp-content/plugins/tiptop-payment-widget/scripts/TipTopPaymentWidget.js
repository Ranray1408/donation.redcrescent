// Global class for theme scripts
window.TipTopPaymentWidget = class {

	constructor() {
		this.widget = new tiptop.Widget();
	}

	/**
	 * Launch payment widget
	 * @param {Object} userInfo - user info
	 * @param {Boolean} isSubscription - true if subscription
	 * @param {Object} paymentData - dynamic data from theme
	 */
	launch(paymentData = {}, isSubscription = false, onSuccess = () => {}) {

		if (!paymentData) {
			console.error('Empty paymentData');
		}

		const today = new Date();
		const dd = String(today.getDate()).padStart(2, '0');
		const mm = String(today.getMonth() + 1).padStart(2, '0'); // Month is 0-indexed
		const yyyy = today.getFullYear();

		const formattedDate = `${mm}${dd}${yyyy}`;

		// Must be unique per payment: same donor may donate several times a day
		const uniqueSuffix = `${Date.now().toString(36)}${Math.random().toString(36).slice(2, 6)}`;

		// Base intent params from plugin settings
		const intentParams = {
			// Per-block terminal from the form, falling back to the global plugin setting
			publicTerminalId: paymentData.customTerminalId || tiptopSettings.terminalId,
			description: paymentData.description || tiptopSettings.description,
			currency: tiptopSettings.currency || 'KZT',
			amount: paymentData.amount,
			accountId: paymentData.userInfo.email,
			externalId: paymentData.externalId || `payment_${paymentData.userInfo.email}_${formattedDate}_${uniqueSuffix}`,
			paymentSchema: 'Single',
			userInfo: paymentData.userInfo,
			receiptEmail: paymentData.userInfo.email,
			// Hide the widget's own receipt-email field: value always comes from our form
			emailBehavior: 'Hidden',
		};

		// Pass metadata for Salesforce
		if (paymentData.metadata) {
			intentParams.metadata = paymentData.metadata;
		}

		// For Salesforce-managed subscription: recurrent goes INSIDE metadata, tokenize in body
		if (isSubscription && intentParams.metadata) {
			intentParams.tokenize = true;
			const now = new Date();
			const yyyy = now.getFullYear();
			const mm = String(now.getMonth() + 1).padStart(2, '0');
			const dd = String(now.getDate()).padStart(2, '0');

			intentParams.metadata.recurrent = {
				interval: 'Month',
				period: 1,
				amount: paymentData.amount,
				startDate: `${yyyy}-${mm}-${dd}T00:00:00.0000000Z`,
			};
		}

		// console.log('intentParams', intentParams);


		this.widget
			.start(intentParams)
			.then(result => {
				//console.log("Payment success:", result);

				const mailData = this.prepareMailData(intentParams);
				this.sendMail(mailData);

				onSuccess(result);
			})
			.catch(error => console.error("Payment error:", error));
	}

	/**
	 * Prepare data for email
	 */
	prepareMailData(intentParams) {
		return {
			firstName: intentParams.userInfo.firstName,
			lastName: intentParams.userInfo.lastName,
			email: intentParams.receiptEmail,
			amount: intentParams.amount,
			currency: intentParams.currency,
			description: intentParams.description,
			externalId: intentParams.externalId,
			birth: intentParams.userInfo.birth || '',
			recurrent: intentParams.metadata?.recurrent || false
		};
	}

	/**
	 * Send mail via WP AJAX
	 */
	sendMail(mailData) {
		const formData = new FormData();
		formData.append('action', 'tiptop_payment_email');
		formData.append('paymentData', JSON.stringify(mailData));

		fetch(tiptopSettings.ajaxUrl, {
			method: 'POST',
			body: formData
		})
			.then(res => res.json())
			.then(data => console.log('Mail result:', data))
			.catch(err => console.error('Mail error:', err));
	}
};
