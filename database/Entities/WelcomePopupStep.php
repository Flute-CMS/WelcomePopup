<?php

namespace Flute\Modules\WelcomePopup\database\Entities;

use Cycle\ActiveRecord\ActiveRecord;
use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\Annotated\Annotation\Relation\BelongsTo;
use Cycle\Annotated\Annotation\Table\Index;

#[Entity(table: 'welcome_popup_steps')]
#[Index(columns: ['popup_id'])]
#[Index(columns: ['sort_order'])]
class WelcomePopupStep extends ActiveRecord
{
    #[Column(type: 'primary')]
    public int $id;

    #[BelongsTo(target: WelcomePopup::class, nullable: false, innerKey: 'popup_id')]
    public ?WelcomePopup $popup = null;

    #[Column(type: 'string')]
    public string $title;

    #[Column(type: 'text')]
    public string $description;

    #[Column(type: 'string', nullable: true)]
    public ?string $icon = null;

    #[Column(type: 'string', nullable: true)]
    public ?string $color = null;

    #[Column(type: 'integer', default: 0)]
    public int $sort_order = 0;

    #[Column(type: 'boolean', default: true)]
    public bool $active = true;
}
