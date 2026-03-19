export class Autocomplete {
    constructor(inputElement, listElement, hiddenElement, apiUrl, dataKey) {
        this.input = inputElement;
        this.list = listElement;
        this.hidden = hiddenElement;
        this.apiUrl = apiUrl;
        this.dataKey = dataKey;
        this.timeout = null;
        this.activeIndex = -1; 

        this.init();
    }

    init() {
        this.input.addEventListener('input', this.handleInput.bind(this));
        this.list.addEventListener('click', this.handleSelection.bind(this));

        this.input.addEventListener('keydown', this.handleKeydown.bind(this));
    }

    handleKeydown(event) {
        const items = Array.from(this.list.children);
        const itemCount = items.length;

        if (itemCount === 0) return;

        if (this.activeIndex > -1) {
            items[this.activeIndex].classList.remove('is-active');
        }

        switch (event.key) {
            case 'ArrowDown':
                event.preventDefault();
                this.activeIndex = (this.activeIndex < itemCount - 1) ? this.activeIndex + 1 : 0;
                break;
            
            case 'ArrowUp':
                event.preventDefault();
                this.activeIndex = (this.activeIndex > 0) ? this.activeIndex - 1 : itemCount - 1;
                break;

            case 'Enter':
                event.preventDefault();
                if (this.activeIndex > -1) {
                    this.simulateSelection(items[this.activeIndex]);
                }
                return;

            case 'Escape':
                this.list.innerHTML = '';
                this.activeIndex = -1;
                return;
                
            default:
                this.activeIndex = -1;
                return;
        }

        if (this.activeIndex > -1) {
            items[this.activeIndex].classList.add('is-active');
            items[this.activeIndex].scrollIntoView({ block: 'nearest' });
        }
    }

    simulateSelection(listItem) {
        const idValue = listItem.dataset.value; 
        const displayValue = listItem.textContent.trim();
        this.input.value = displayValue;
        this.hidden.value = idValue; 
        this.list.innerHTML = '';
        this.activeIndex = -1;

        const event = new CustomEvent('autocomplete:select', {
            detail: {
                id: idValue,
                value: displayValue
            }
        });
        this.input.dispatchEvent(event);
    }

    handleSelection(event) {
        console.log('handleSelection called');
        const selectedListItem = event.target.closest('li');
        console.log(selectedListItem);
        
        if (selectedListItem) {
            this.simulateSelection(selectedListItem); 
            console.log('Selected by Click:', selectedListItem.dataset.value);
        }
    }
    
    handleInput(event) {
        this.activeIndex = -1;
    }

    async fetchData(query) {
        const url = new URL(this.apiUrl);
        url.searchParams.append('query', query);

        if (this.abortController) {
            this.abortController.abort();
        }
        this.abortController = new AbortController();
        const { signal } = this.abortController;

        try {
            const response = await fetch(url, { signal });
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            this.data = await response.json();
            this.renderSuggestions();

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Error fetching data for autocomplete:', error);
        }
    }


    handleInput(event) {
        const query = event.target.value.toLowerCase().trim();

        if (query.length < 3) {
            this.list.innerHTML = '';
            return;
        }

        this.fetchData(query);
    }

    renderSuggestions() {
        this.list.innerHTML = '';

        if (this.data.length === 0) {
            return;
        }
        
        this.data.forEach(item => {
            const idValue = item.id;
            const displayValue = item[this.dataKey];

            const listItem = document.createElement('li');
            listItem.textContent = String(displayValue);
            listItem.dataset.value = String(idValue);
            listItem.dataset.displayValue = displayValue;
            this.list.appendChild(listItem);
        });
    }

    handleClickOutside(event) {
        const container = this.input.parentElement;
        if (container && !container.contains(event.target)) {
            this.list.innerHTML = '';
        }
    }
}