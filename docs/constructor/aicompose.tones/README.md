[Overview](../../README.md) / [Constructors](../../constructors.md) / [aicompose](../../constructors.md#aicompose) / tones

# aicompose.tones

The list of saved AI composer tones of the current user

```tl
aicompose.tones#6c9d0efe hash:long tones:Vector<AiComposeTone> users:Vector<User> = aicompose.Tones;
```

* ID : `#6c9d0efe`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/aicompose.tones/](https://tl.liveproto.dev/constructor/aicompose.tones/)
* Telegram docs : [core.telegram.org/constructor/aicompose.tones](https://core.telegram.org/constructor/aicompose.tones)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash for pagination, for more info click here |
| `tones` | `Vector<`[`AiComposeTone`](../../type/AiComposeTone/README.md)`>` | Required | The saved AI composer tones |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users (i.e. the authors of the tones) |

## Type

[`aicompose.Tones`](../../type/aicompose.Tones/README.md)

Other constructors of this type : [`aicompose.tonesNotModified`](../../constructor/aicompose.tonesNotModified/README.md)

## Related

[`aicompose.tonesNotModified`](../../constructor/aicompose.tonesNotModified/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
