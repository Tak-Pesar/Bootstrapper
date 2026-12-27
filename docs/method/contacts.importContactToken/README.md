[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / importContactToken

# contacts.importContactToken

Obtain user info from a temporary profile link

```tl
contacts.importContactToken#13005788 token:string = User;
```

* ID : `#13005788`
* Schema : API , Layer 233
* Added : [Layer 150](../../layer/150/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.importContactToken/](https://tl.liveproto.dev/method/contacts.importContactToken/)
* Telegram docs : [core.telegram.org/method/contacts.importContactToken](https://core.telegram.org/method/contacts.importContactToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `token` | `string` | Required | The token extracted from the temporary profile link |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `IMPORT_TOKEN_INVALID` | The specified token is invalid |

## Related

[`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContacts`](../../method/contacts.importContacts/README.md) , [`contacts.importNoPaidMessagesToken`](../../method/contacts.importNoPaidMessagesToken/README.md) , [`contacts.acceptContact`](../../method/contacts.acceptContact/README.md) , [`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.updateContactNote`](../../method/contacts.updateContactNote/README.md)

## Layer history

* [Layer 150](../../layer/150/README.md) : Added
