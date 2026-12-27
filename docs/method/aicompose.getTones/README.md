[Overview](../../README.md) / [Methods](../../methods.md) / [aicompose](../../methods.md#aicompose) / getTones

# aicompose.getTones

Fetch the list of saved AI composer tones of the current user

```tl
aicompose.getTones#abd59201 hash:long = aicompose.Tones;
```

* ID : `#abd59201`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/aicompose.getTones/](https://tl.liveproto.dev/method/aicompose.getTones/)
* Telegram docs : [core.telegram.org/method/aicompose.getTones](https://core.telegram.org/method/aicompose.getTones)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash from a previously cached [aicompose.tones](../../constructor/aicompose.tones/README.md).hash to avoid refetching the list if it hasn't changed; initially 0 |

## Result

[`aicompose.Tones`](../../type/aicompose.Tones/README.md)

Constructors that can be returned : [`aicompose.tonesNotModified`](../../constructor/aicompose.tonesNotModified/README.md) , [`aicompose.tones`](../../constructor/aicompose.tones/README.md)

## Related

[`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getToneExample`](../../method/aicompose.getToneExample/README.md) , [`aicompose.createTone`](../../method/aicompose.createTone/README.md) , [`aicompose.deleteTone`](../../method/aicompose.deleteTone/README.md) , [`aicompose.saveTone`](../../method/aicompose.saveTone/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
