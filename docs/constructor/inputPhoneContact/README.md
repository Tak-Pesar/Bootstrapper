[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPhoneContact

# inputPhoneContact

Phone contact

```tl
inputPhoneContact#6a1dc4be flags:# client_id:long phone:string first_name:string last_name:string note:flags.0?TextWithEntities = InputContact;
```

* ID : `#6a1dc4be`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPhoneContact/](https://tl.liveproto.dev/constructor/inputPhoneContact/)
* Telegram docs : [core.telegram.org/constructor/inputPhoneContact](https://core.telegram.org/constructor/inputPhoneContact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `client_id` | `long` | Required | An arbitrary 64-bit integer: it should be set, for example, to an incremental number when using [contacts.importContacts](../../method/contacts.importContacts/README.md), in order to retry importing only the contacts that weren't imported successfully, according to the client\_ids returned in [contacts.importedContacts](../../constructor/contacts.importedContacts/README.md).retry\_contacts |
| `phone` | `string` | Required | Phone number |
| `first_name` | `string` | Required | Contact's first name |
| `last_name` | `string` | Required | Contact's last name |
| `note` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.0` | A private note for this contact, only visible to us; see here for more info on contact notes |

## Type

[`InputContact`](../../type/InputContact/README.md)

## Related

[`inputCollectiblePhone`](../../constructor/inputCollectiblePhone/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`savedPhoneContact`](../../constructor/savedPhoneContact/README.md) , [`inputMessagesFilterContacts`](../../constructor/inputMessagesFilterContacts/README.md) , [`inputMessagesFilterPhoneCalls`](../../constructor/inputMessagesFilterPhoneCalls/README.md) , [`inputPrivacyKeyPhoneCall`](../../constructor/inputPrivacyKeyPhoneCall/README.md) , [`inputPrivacyKeyPhoneNumber`](../../constructor/inputPrivacyKeyPhoneNumber/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
