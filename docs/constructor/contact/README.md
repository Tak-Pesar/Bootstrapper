[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / contact

# contact

A contact of the current user that is registered in the system

```tl
contact#145ade0b user_id:long mutual:Bool = Contact;
```

* ID : `#145ade0b`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contact/](https://tl.liveproto.dev/constructor/contact/)
* Telegram docs : [core.telegram.org/constructor/contact](https://core.telegram.org/constructor/contact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User identifier |
| `mutual` | [`Bool`](../../type/Bool/README.md) | Required | Current user is in the user's contact list |

## Type

[`Contact`](../../type/Contact/README.md)

## Related

[`contactBirthday`](../../constructor/contactBirthday/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`importedContact`](../../constructor/importedContact/README.md) , [`popularContact`](../../constructor/popularContact/README.md) , [`channelParticipantsContacts`](../../constructor/channelParticipantsContacts/README.md) , [`exportedContactToken`](../../constructor/exportedContactToken/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputPhoneContact`](../../constructor/inputPhoneContact/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
