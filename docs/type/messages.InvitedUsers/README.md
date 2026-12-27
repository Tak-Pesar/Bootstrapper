[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / InvitedUsers

# messages.InvitedUsers

Contains info about successfully or unsuccessfully invited users

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.InvitedUsers/](https://tl.liveproto.dev/type/messages.InvitedUsers/)
* Telegram docs : [core.telegram.org/type/messages.InvitedUsers](https://core.telegram.org/type/messages.InvitedUsers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.invitedUsers`](../../constructor/messages.invitedUsers/README.md) | `#7f5defa6` | Contains info about successfully or unsuccessfully invited users |

## Signature

```tl
messages.invitedUsers#7f5defa6 updates:Updates missing_invitees:Vector<MissingInvitee> = messages.InvitedUsers;
```

## Used by

### Returned by 3

[`channels.inviteToChannel`](../../method/channels.inviteToChannel/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
