<?php

namespace App\Livewire;

use Livewire\Component;

class PdfToolbar extends Component
{
    public string $activeTool = 'select';
    public string $color = '#000000';
    public string $highlightColor = '#FFFF00';
    public int $fontSize = 16;
    public string $fontFamily = 'Arial';
    public int $brushSize = 3;
    public float $opacity = 1.0;
    public bool $bold = false;
    public bool $italic = false;
    public bool $underline = false;

    public function setTool(string $tool): void
    {
        $this->activeTool = $tool;
        $this->dispatch('tool-changed', tool: $tool);
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
        $this->dispatch('color-changed', color: $color);
    }

    public function setHighlightColor(string $color): void
    {
        $this->highlightColor = $color;
        $this->dispatch('highlight-color-changed', color: $color);
    }

    public function setFontSize(int $size): void
    {
        $this->fontSize = max(8, min(72, $size));
        $this->dispatch('font-size-changed', size: $this->fontSize);
    }

    public function setFontFamily(string $family): void
    {
        $this->fontFamily = $family;
        $this->dispatch('font-family-changed', family: $family);
    }

    public function setBrushSize(int $size): void
    {
        $this->brushSize = max(1, min(50, $size));
        $this->dispatch('brush-size-changed', size: $this->brushSize);
    }

    public function setOpacity(float $opacity): void
    {
        $this->opacity = max(0.1, min(1.0, $opacity));
        $this->dispatch('opacity-changed', opacity: $this->opacity);
    }

    public function toggleBold(): void
    {
        $this->bold = !$this->bold;
        $this->dispatch('text-style-changed', bold: $this->bold, italic: $this->italic, underline: $this->underline);
    }

    public function toggleItalic(): void
    {
        $this->italic = !$this->italic;
        $this->dispatch('text-style-changed', bold: $this->bold, italic: $this->italic, underline: $this->underline);
    }

    public function toggleUnderline(): void
    {
        $this->underline = !$this->underline;
        $this->dispatch('text-style-changed', bold: $this->bold, italic: $this->italic, underline: $this->underline);
    }

    public function render()
    {
        return view('livewire.pdf-toolbar');
    }
}
