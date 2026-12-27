[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / importedContact

# importedContact

Successfully imported contact

```tl
importedContact#c13e3c50 user_id:long client_id:long = ImportedContact;
```

* ID : `#c13e3c50`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/importedContact/](https://tl.liveproto.dev/constructor/importedContact/)
* Telegram docs : [core.telegram.org/constructor/importedContact](https://core.telegram.org/constructor/importedContact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User identifier |
| `client_id` | `long` | Required | The contact's client identifier (passed to one of the [InputContact](../../type/InputContact/README.md) constructors) |

## Type

[`ImportedContact`](../../type/ImportedContact/README.md)

## Related

[`contact`](../../constructor/contact/README.md) , [`contactBirthday`](../../constructor/contactBirthday/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`popularContact`](../../constructor/popularContact/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md) , [`exportedContactToken`](../../constructor/exportedContactToken/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputPhoneContact`](../../constructor/inputPhoneContact/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
