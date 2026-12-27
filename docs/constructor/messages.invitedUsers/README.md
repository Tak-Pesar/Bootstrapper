[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / invitedUsers

# messages.invitedUsers

Contains info about successfully or unsuccessfully invited users

```tl
messages.invitedUsers#7f5defa6 updates:Updates missing_invitees:Vector<MissingInvitee> = messages.InvitedUsers;
```

* ID : `#7f5defa6`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.invitedUsers/](https://tl.liveproto.dev/constructor/messages.invitedUsers/)
* Telegram docs : [core.telegram.org/constructor/messages.invitedUsers](https://core.telegram.org/constructor/messages.invitedUsers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `updates` | [`Updates`](../../type/Updates/README.md) | Required | List of updates about successfully invited users (and eventually info about the created group) |
| `missing_invitees` | `Vector<`[`MissingInvitee`](../../type/MissingInvitee/README.md)`>` | Required | A list of users that could not be invited, along with the reason why they couldn't be invited |

## Type

[`messages.InvitedUsers`](../../type/messages.InvitedUsers/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
