[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / dismissSuggestion

# help.dismissSuggestion

Dismiss a suggestion, see here for more info

```tl
help.dismissSuggestion#f50dbaa1 peer:InputPeer suggestion:string = Bool;
```

* ID : `#f50dbaa1`
* Schema : API , Layer 233
* Added : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.dismissSuggestion/](https://tl.liveproto.dev/method/help.dismissSuggestion/)
* Telegram docs : [core.telegram.org/method/help.dismissSuggestion](https://core.telegram.org/method/help.dismissSuggestion)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | In the case of pending suggestions in channels, the channel ID |
| `suggestion` | `string` | Required | Suggestion, see here for more info |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Added
