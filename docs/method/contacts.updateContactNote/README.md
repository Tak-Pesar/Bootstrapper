[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / updateContactNote

# contacts.updateContactNote

Update the private note associated to a contact; see here for more info

```tl
contacts.updateContactNote#139f63fb id:InputUser note:TextWithEntities = Bool;
```

* ID : `#139f63fb`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.updateContactNote/](https://tl.liveproto.dev/method/contacts.updateContactNote/)
* Telegram docs : [core.telegram.org/method/contacts.updateContactNote](https://core.telegram.org/method/contacts.updateContactNote)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | The contact |
| `note` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The note |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CONTACT_ID_INVALID` | The provided contact ID is invalid |
| 400 | `CONTACT_MISSING` | The specified user is not a contact |

## Related

[`contacts.acceptContact`](../../method/contacts.acceptContact/README.md) , [`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.importContacts`](../../method/contacts.importContacts/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
