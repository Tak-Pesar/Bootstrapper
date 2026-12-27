[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / availableEffects

# messages.availableEffects

The full list of usable animated message effects

```tl
messages.availableEffects#bddb616e hash:int effects:Vector<AvailableEffect> documents:Vector<Document> = messages.AvailableEffects;
```

* ID : `#bddb616e`
* Schema : API , Layer 233
* Added : [Layer 180](../../layer/180/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.availableEffects/](https://tl.liveproto.dev/constructor/messages.availableEffects/)
* Telegram docs : [core.telegram.org/constructor/messages.availableEffects](https://core.telegram.org/constructor/messages.availableEffects)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |
| `effects` | `Vector<`[`AvailableEffect`](../../type/AvailableEffect/README.md)`>` | Required | Message effects |
| `documents` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Documents specified in the effects constructors |

## Type

[`messages.AvailableEffects`](../../type/messages.AvailableEffects/README.md)

Other constructors of this type : [`messages.availableEffectsNotModified`](../../constructor/messages.availableEffectsNotModified/README.md)

## Related

[`messages.availableEffectsNotModified`](../../constructor/messages.availableEffectsNotModified/README.md) , [`messages.availableReactions`](../../constructor/messages.availableReactions/README.md) , [`messages.availableReactionsNotModified`](../../constructor/messages.availableReactionsNotModified/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Added
