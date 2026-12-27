[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getAvailableEffects

# messages.getAvailableEffects

Fetch the full list of usable animated message effects

```tl
messages.getAvailableEffects#dea20a39 hash:int = messages.AvailableEffects;
```

* ID : `#dea20a39`
* Schema : API , Layer 233
* Added : [Layer 180](../../layer/180/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getAvailableEffects/](https://tl.liveproto.dev/method/messages.getAvailableEffects/)
* Telegram docs : [core.telegram.org/method/messages.getAvailableEffects](https://core.telegram.org/method/messages.getAvailableEffects)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`messages.AvailableEffects`](../../type/messages.AvailableEffects/README.md)

Constructors that can be returned : [`messages.availableEffectsNotModified`](../../constructor/messages.availableEffectsNotModified/README.md) , [`messages.availableEffects`](../../constructor/messages.availableEffects/README.md)

## Related

[`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Added
