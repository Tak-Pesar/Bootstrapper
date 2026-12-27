[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / toggleGroupCallStartSubscription

# phone.toggleGroupCallStartSubscription

Subscribe or unsubscribe to a scheduled group call

```tl
phone.toggleGroupCallStartSubscription#219c34e6 call:InputGroupCall subscribed:Bool = Updates;
```

* ID : `#219c34e6`
* Schema : API , Layer 233
* Added : [Layer 127](../../layer/127/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.toggleGroupCallStartSubscription/](https://tl.liveproto.dev/method/phone.toggleGroupCallStartSubscription/)
* Telegram docs : [core.telegram.org/method/phone.toggleGroupCallStartSubscription](https://core.telegram.org/method/phone.toggleGroupCallStartSubscription)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Scheduled video chat/livestream that has not started yet |
| `subscribed` | [`Bool`](../../type/Bool/README.md) | Required | Whether to receive a service-notification message when the call starts |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `GROUPCALL_ALREADY_STARTED` | The groupcall has already started, you can join directly using [phone.joinGroupCall](../../method/phone.joinGroupCall/README.md) |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.startScheduledGroupCall`](../../method/phone.startScheduledGroupCall/README.md) , [`phone.toggleGroupCallRecord`](../../method/phone.toggleGroupCallRecord/README.md) , [`phone.toggleGroupCallSettings`](../../method/phone.toggleGroupCallSettings/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md)

## Layer history

* [Layer 127](../../layer/127/README.md) : Added
