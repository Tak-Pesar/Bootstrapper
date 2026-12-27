[Overview](../../README.md) / [Constructors](../../constructors.md) / [phone](../../constructors.md#phone) / groupCallStars

# phone.groupCallStars

Contains a live story's total donations and top donors, see paid live story donations

```tl
phone.groupCallStars#9d1dbd26 total_stars:long top_donors:Vector<GroupCallDonor> chats:Vector<Chat> users:Vector<User> = phone.GroupCallStars;
```

* ID : `#9d1dbd26`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phone.groupCallStars/](https://tl.liveproto.dev/constructor/phone.groupCallStars/)
* Telegram docs : [core.telegram.org/constructor/phone.groupCallStars](https://core.telegram.org/constructor/phone.groupCallStars)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `total_stars` | `long` | Required | Total Stars donated to the live story |
| `top_donors` | `Vector<`[`GroupCallDonor`](../../type/GroupCallDonor/README.md)`>` | Required | Top donors |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in top\_donors |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in top\_donors |

## Type

[`phone.GroupCallStars`](../../type/phone.GroupCallStars/README.md)

## Related

[`phone.groupCall`](../../constructor/phone.groupCall/README.md) , [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md) , [`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md) , [`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md) , [`phone.groupParticipants`](../../constructor/phone.groupParticipants/README.md) , [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
