[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / availableReaction

# availableReaction

Animations associated with a message reaction

```tl
availableReaction#c077ec01 flags:# inactive:flags.0?true premium:flags.2?true reaction:string title:string static_icon:Document appear_animation:Document select_animation:Document activate_animation:Document effect_animation:Document around_animation:flags.1?Document center_icon:flags.1?Document = AvailableReaction;
```

* ID : `#c077ec01`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/availableReaction/](https://tl.liveproto.dev/constructor/availableReaction/)
* Telegram docs : [core.telegram.org/constructor/availableReaction](https://core.telegram.org/constructor/availableReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inactive` | `true` | Flag `flags.0` | If not set, the reaction can be added to new messages and enabled in chats |
| `premium` | `true` | Flag `flags.2` | Whether this reaction can only be used by Telegram Premium users |
| `reaction` | `string` | Required | Reaction emoji |
| `title` | `string` | Required | Reaction description |
| `static_icon` | [`Document`](../../type/Document/README.md) | Required | Static icon for the reaction |
| `appear_animation` | [`Document`](../../type/Document/README.md) | Required | The animated sticker to show when the user opens the reaction dropdown |
| `select_animation` | [`Document`](../../type/Document/README.md) | Required | The animated sticker to show when the user hovers over the reaction |
| `activate_animation` | [`Document`](../../type/Document/README.md) | Required | The animated sticker to show when the reaction is chosen and activated |
| `effect_animation` | [`Document`](../../type/Document/README.md) | Required | The background effect (still an animated sticker) to play under the activate\_animation, when the reaction is chosen and activated |
| `around_animation` | [`Document`](../../type/Document/README.md) | Optional `flags.1` | The animation that plays around the button when you press an existing reaction (played together with center\_icon) |
| `center_icon` | [`Document`](../../type/Document/README.md) | Optional `flags.1` | The animation of the emoji inside the button when you press an existing reaction (played together with around\_animation) |

## Type

[`AvailableReaction`](../../type/AvailableReaction/README.md)

## Related

[`channelAdminLogEventActionChangeAvailableReactions`](../../constructor/channelAdminLogEventActionChangeAvailableReactions/README.md) , [`availableEffect`](../../constructor/availableEffect/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`reactionCount`](../../constructor/reactionCount/README.md) , [`reactionEmoji`](../../constructor/reactionEmoji/README.md) , [`reactionEmpty`](../../constructor/reactionEmpty/README.md) , [`reactionPaid`](../../constructor/reactionPaid/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 137](../../layer/137/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
