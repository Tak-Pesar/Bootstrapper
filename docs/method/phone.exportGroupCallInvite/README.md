[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / exportGroupCallInvite

# phone.exportGroupCallInvite

Get an invite link for a public video chat/livestream

```tl
phone.exportGroupCallInvite#e6aa647f flags:# can_self_unmute:flags.0?true call:InputGroupCall = phone.ExportedGroupCallInvite;
```

* ID : `#e6aa647f`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.exportGroupCallInvite/](https://tl.liveproto.dev/method/phone.exportGroupCallInvite/)
* Telegram docs : [core.telegram.org/method/phone.exportGroupCallInvite](https://core.telegram.org/method/phone.exportGroupCallInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `can_self_unmute` | `true` | Flag `flags.0` | For public video chats/livestreams, group call admins only: allow users that join using this link to speak without explicitly requesting permission, for example by raising their hand |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | The public video chat/livestream |

## Result

[`phone.ExportedGroupCallInvite`](../../type/phone.ExportedGroupCallInvite/README.md)

Constructors that can be returned : [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |
| 403 | `PUBLIC_CHANNEL_MISSING` | You can only export group call invite links for public chats or channels |

## Related

[`phone.inviteToGroupCall`](../../method/phone.inviteToGroupCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md) , [`phone.leaveGroupCall`](../../method/phone.leaveGroupCall/README.md) , [`phone.declineConferenceCallInvite`](../../method/phone.declineConferenceCallInvite/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Added
