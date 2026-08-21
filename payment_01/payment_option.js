document.addEventListener('DOMContentLoaded', function () {
    const addCardBtn = document.getElementById('add-card-btn');
    const cardFormContainer = document.getElementById('card-form-container');
    const cancelBtn = document.getElementById('cancel_btn');
    const cardForm = document.getElementById('card-form');
    const cardListBody = document.getElementById('card-list-body');

    addCardBtn.addEventListener('click', function () {
        cardFormContainer.classList.add('show');
    });

    cancelBtn.addEventListener('click', function () {
        cardFormContainer.classList.remove('show');
    });

    cardForm.addEventListener('submit', function (e) {
        // Optional: Add any form validation here if needed
        // If validation fails, you can prevent form submission by calling e.preventDefault()

        // Example validation (simple check for empty fields)
        const bankcardNumber = document.getElementById('bankcard_number').value;
        const bankcardName = document.getElementById('bankcard_name').value;
        const bankcardDate = document.getElementById('bankcard_date').value;
        const bankcardCcv = document.getElementById('bankcard_ccv').value;

        if (!bankcardNumber || !bankcardName || !bankcardDate || !bankcardCcv) {
            alert("Please fill out all fields.");
          e.preventDefault(); // Prevent form submission if validation fails
        }
    });

    // Function to update the card list dynamically (Optional, for front-end purposes)
    function updateCardList(bankcardNumber, bankcardDate, cardId) {
        const newRow = document.createElement('tr');
        
        const cardNumberCell = document.createElement('td');
        cardNumberCell.textContent = bankcardNumber;

        const cardExpiryCell = document.createElement('td');
        cardExpiryCell.textContent = `Expires ${bankcardDate}`;

        const actionCell = document.createElement('td');
        const deleteForm = document.createElement('form');
        deleteForm.method = 'post';
        deleteForm.action = 'payment_option.php';

        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'card_id';
        hiddenInput.value = cardId;

        const deleteButton = document.createElement('button');
        deleteButton.type = 'submit';
        deleteButton.name = 'delete';
        deleteButton.classList.add('delete-btn');
        deleteButton.textContent = 'Delete';

        deleteForm.appendChild(hiddenInput);
        deleteForm.appendChild(deleteButton);
        actionCell.appendChild(deleteForm);

        newRow.appendChild(cardNumberCell);
        newRow.appendChild(cardExpiryCell);
        newRow.appendChild(actionCell);

        cardListBody.appendChild(newRow);
    }
})
