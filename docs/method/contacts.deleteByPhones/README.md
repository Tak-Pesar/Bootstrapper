[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / deleteByPhones

# contacts.deleteByPhones

Delete contacts by phone number

```tl
contacts.deleteByPhones#1013fd9e phones:Vector<string> = Bool;
```

* ID : `#1013fd9e`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.deleteByPhones/](https://tl.liveproto.dev/method/contacts.deleteByPhones/)
* Telegram docs : [core.telegram.org/method/contacts.deleteByPhones](https://core.telegram.org/method/contacts.deleteByPhones)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phones` | `Vector<string>` | Required | Phone numbers |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`contacts.resolvePhone`](../../method/contacts.resolvePhone/README.md)

## Layer history

* [Layer 91](../../layer/91/README.md) : Added
* [Layer 1](../../layer/1/README.md) : Added
