<?php

namespace Flute\Modules\WelcomePopup\database\Entities;

use Cycle\ActiveRecord\ActiveRecord;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\HasMany;
use Cycle\Annotated\Annotation\Table\Index;
use DateTimeImmutable;

#[Entity(table: 'welcome_popups')]
#[Index(columns: ['active'])]
#[Index(columns: ['sort_order'])]
class WelcomePopup extends ActiveRecord
{
    #[Column(type: 'primary')]
    public int $id;

    #[Column(type: 'string')]
    public string $name;

    #[Column(type: 'string', default: 'steps')]
    public string $mode = 'steps';

    #[Column(type: 'boolean', default: true)]
    public bool $active = true;

    #[Column(type: 'boolean', default: true)]
    public bool $show_once = true;

    #[Column(type: 'boolean', default: false)]
    public bool $show_for_guests = false;

    #[Column(type: 'boolean', default: true)]
    public bool $show_for_users = true;

    // Info mode settings (JSON)
    #[Column(type: 'string', nullable: true)]
    public ?string $info_title = null;

    #[Column(type: 'text', nullable: true)]
    public ?string $info_content = null;

    #[Column(type: 'string', nullable: true)]
    public ?string $info_icon = null;

    #[Column(type: 'string', nullable: true)]
    public ?string $info_color = null;

    #[Column(type: 'string', nullable: true)]
    public ?string $info_button_text = null;

    // Steps mode settings
    #[Column(type: 'string', nullable: true)]
    public ?string $button_next = null;

    #[Column(type: 'string', nullable: true)]
    public ?string $button_finish = null;

    #[Column(type: 'integer', default: 0)]
    public int $sort_order = 0;

    #[Column(type: 'datetime')]
    public DateTimeImmutable $createdAt;

    #[Column(type: 'datetime')]
    public DateTimeImmutable $updatedAt;

    #[HasMany(target: WelcomePopupStep::class, innerKey: 'id', outerKey: 'popup_id')]
    public array $steps = [];

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
    }

    public function getInfoSettings(): array
    {
        return [
            'title' => $this->info_title ?? 'Welcome!',
            'content' => $this->info_content ?? '',
            'icon' => $this->info_icon ?? 'ph.bold.info-bold',
            'color' => $this->info_color ?? '#3b82f6',
            'button_text' => $this->info_button_text ?? 'Got it!',
        ];
    }

    public function getStepsSettings(): array
    {
        return [
            'button_next' => $this->button_next ?? 'Continue',
            'button_finish' => $this->button_finish ?? 'Get Started',
        ];
    }
}
