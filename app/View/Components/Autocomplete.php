<?php
namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Autocomplete extends Component
{
    public string $url;
    public string $dataKey;
    public string $placeholder;
    public string $label;
    public string $name;
    public ?string $value;
    public ?string $displayValue;

    /**
     * Create a new component instance.
     *
     * @param string $url The route for the search endpoint (e.g., route('search.customers'))
     * @param string $dataKey The key of the field to be displayed (e.g., 'name')
     * @param string $placeholder The placeholder text for the input
     * @param string $label The text label for the input field.
     * @param string $name The name attribute for the input field.
     * @param string|null $value The initial value for the input field.
     * @param string|null $displayValue The display value for the input field.
     */
    public function __construct(
        string $url,
        string $dataKey,
        string $placeholder = 'Type to search...',
        string $label = 'Search:',
        string $name = 'autocomplete',
        ?string $value = null,
        ?string $displayValue = null
        )
    {
        $this->url = $url;
        $this->dataKey = $dataKey;
        $this->placeholder = $placeholder;
        $this->label = $label;
        $this->name = $name;
        $this->value = $value;
        $this->displayValue = $displayValue;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.autocomplete');
    }
}