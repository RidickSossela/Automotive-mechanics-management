import './bootstrap';
import '../css/theme.css';
import { Autocomplete } from './autocomplete'; 

document.addEventListener('DOMContentLoaded', () => {
    console.log('Autocomplete script is running.'); // Adicione isso!
    // ... (resto da lógica de inicialização)
});
// ... dentro do seu document.addEventListener('DOMContentLoaded', ...

document.querySelectorAll('[data-autocomplete-input]').forEach(input => {
    input.addEventListener('autocomplete:select', (event) => {
        console.log('Seleção feita!');
        console.log('ID do Cliente Selecionado:', event.detail.id);
        
        // Você usaria esse ID para preencher um campo hidden, por exemplo.
    });
});
document.addEventListener('DOMContentLoaded', () => {
    const containers = document.querySelectorAll('.autocomplete-container');
    
containers.forEach(container => {
        const inputElement = container.querySelector('[data-autocomplete-target="input"]');
        const listElement = container.querySelector('[data-autocomplete-target="list"]');
        const hiddenElement = container.querySelector('[data-autocomplete-target="hidden"]');

        const apiUrl = container.dataset.autocompleteUrl;
        const dataKey = container.dataset.autocompleteKey;
        console.log(inputElement , listElement , hiddenElement , apiUrl , dataKey);
        
        if (inputElement && listElement && hiddenElement && apiUrl && dataKey) {
            
            new Autocomplete(inputElement, listElement, hiddenElement, apiUrl, dataKey);
            console.log(`Initialized Autocomplete for: ${apiUrl}`);
        }
    });
});