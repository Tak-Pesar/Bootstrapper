[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / availableEffect

# availableEffect

Represents a message effect

```tl
availableEffect#93c3e27e flags:# premium_required:flags.2?true id:long emoticon:string static_icon_id:flags.0?long effect_sticker_id:long effect_animation_id:flags.1?long = AvailableEffect;
```

* ID : `#93c3e27e`
* Schema : API , Layer 233
* Added : [Layer 180](../../layer/180/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/availableEffect/](https://tl.liveproto.dev/constructor/availableEffect/)
* Telegram docs : [core.telegram.org/constructor/availableEffect](https://core.telegram.org/constructor/availableEffect)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `premium_required` | `true` | Flag `flags.2` | Whether a Premium subscription is required to use this effect |
| `id` | `long` | Required | Unique effect ID |
| `emoticon` | `string` | Required | Emoji corresponding to the effect, to be used as icon for the effect if static\_icon\_id is not set |
| `static_icon_id` | `long` | Optional `flags.0` | ID of the document containing the static icon (WEBP) of the effect |
| `effect_sticker_id` | `long` | Required | Contains the preview animation (TGS format ), used for the effect selection menu |
| `effect_animation_id` | `long` | Optional `flags.1` | If set, contains the actual animated effect (TGS format ). If not set, the animated effect must be set equal to the premium animated sticker effect associated to the animated sticker specified in effect\_sticker\_id (always different from the preview animation, fetched thanks to the [videoSize](../../constructor/videoSize/README.md) of type f as specified here ) |

## Type

[`AvailableEffect`](../../type/AvailableEffect/README.md)

## Related

[`availableReaction`](../../constructor/availableReaction/README.md) , [`updateChannelAvailableMessages`](../../constructor/updateChannelAvailableMessages/README.md) , [`channelAdminLogEventActionChangeAvailableReactions`](../../constructor/channelAdminLogEventActionChangeAvailableReactions/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Added
