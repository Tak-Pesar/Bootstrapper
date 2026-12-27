[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputGroupCallInviteMessage

# inputGroupCallInviteMessage

Identifies a conference call using its [messageActionConferenceCall](../../constructor/messageActionConferenceCall/README.md) invitation service message

```tl
inputGroupCallInviteMessage#8c10603f msg_id:int = InputGroupCall;
```

* ID : `#8c10603f`
* Schema : API , Layer 233
* Added : [Layer 202](../../layer/202/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputGroupCallInviteMessage/](https://tl.liveproto.dev/constructor/inputGroupCallInviteMessage/)
* Telegram docs : [core.telegram.org/constructor/inputGroupCallInviteMessage](https://core.telegram.org/constructor/inputGroupCallInviteMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `msg_id` | `int` | Required | ID of the [messageActionConferenceCall](../../constructor/messageActionConferenceCall/README.md) |

## Type

[`InputGroupCall`](../../type/InputGroupCall/README.md)

Other constructors of this type : [`inputGroupCall`](../../constructor/inputGroupCall/README.md) , [`inputGroupCallSlug`](../../constructor/inputGroupCallSlug/README.md)

## Related

[`messageActionInviteToGroupCall`](../../constructor/messageActionInviteToGroupCall/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`inputGroupCall`](../../constructor/inputGroupCall/README.md) , [`inputGroupCallSlug`](../../constructor/inputGroupCallSlug/README.md) , [`inputGroupCallStream`](../../constructor/inputGroupCallStream/README.md) , [`messageActionGroupCall`](../../constructor/messageActionGroupCall/README.md) , [`updateGroupCallMessage`](../../constructor/updateGroupCallMessage/README.md) , [`inputMessagesFilterPhoneCalls`](../../constructor/inputMessagesFilterPhoneCalls/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Added
