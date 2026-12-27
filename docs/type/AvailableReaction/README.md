[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AvailableReaction

# AvailableReaction

Animations associated with a message reaction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AvailableReaction/](https://tl.liveproto.dev/type/AvailableReaction/)
* Telegram docs : [core.telegram.org/type/AvailableReaction](https://core.telegram.org/type/AvailableReaction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`availableReaction`](../../constructor/availableReaction/README.md) | `#c077ec01` | Animations associated with a message reaction |

## Signature

```tl
availableReaction#c077ec01 flags:# inactive:flags.0?true premium:flags.2?true reaction:string title:string static_icon:Document appear_animation:Document select_animation:Document activate_animation:Document effect_animation:Document around_animation:flags.1?Document center_icon:flags.1?Document = AvailableReaction;
```

## Used by

### Contained in 1

[`messages.availableReactions`](../../constructor/messages.availableReactions/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
