[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / importNoPaidMessagesToken

# contacts.importNoPaidMessagesToken

```tl
contacts.importNoPaidMessagesToken#35a7c6ca user_id:InputUser token:string = User;
```

* ID : `#35a7c6ca`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.importNoPaidMessagesToken/](https://tl.liveproto.dev/method/contacts.importNoPaidMessagesToken/)
* Telegram docs : [core.telegram.org/method/contacts.importNoPaidMessagesToken](https://core.telegram.org/method/contacts.importNoPaidMessagesToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required |  |
| `token` | `string` | Required |  |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Related

[`contacts.exportNoPaidMessagesToken`](../../method/contacts.exportNoPaidMessagesToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
