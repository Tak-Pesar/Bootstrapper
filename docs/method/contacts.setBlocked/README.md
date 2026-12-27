[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / setBlocked

# contacts.setBlocked

Replace the contents of an entire blocklist, see here for more info

```tl
contacts.setBlocked#94c65c76 flags:# my_stories_from:flags.0?true id:Vector<InputPeer> limit:int = Bool;
```

* ID : `#94c65c76`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.setBlocked/](https://tl.liveproto.dev/method/contacts.setBlocked/)
* Telegram docs : [core.telegram.org/method/contacts.setBlocked](https://core.telegram.org/method/contacts.setBlocked)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `my_stories_from` | `true` | Flag `flags.0` | Whether to edit the story blocklist; if not set, will edit the main blocklist. See here for differences between the two |
| `id` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Full content of the blocklist |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`contacts.getBlocked`](../../method/contacts.getBlocked/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Added
