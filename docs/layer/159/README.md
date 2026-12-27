[Overview](../../README.md) / [Layers](../../layers.md) / Layer 159

# Layer 159

Compared with layer 158

* Date : 2023-07-20
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/29d0c8c2eca5cbb196d8d66910aac0e200a736f1/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 158](../../layer/158/README.md)
* Next : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/159/](https://tl.liveproto.dev/layer/159/)

## Methods `+2 ~1 -1`

### Added 2

```diff
+ account.invalidateSignInCodes#ca8ae8ba codes:Vector<string> = Bool;
+ channels.clickSponsoredMessage#18afbc93 channel:InputChannel random_id:bytes = Bool;
```

[`account.invalidateSignInCodes`](../../method/account.invalidateSignInCodes/README.md)

### Changed 1

```diff
- updates.getDifference#25939651 flags:# pts:int pts_total_limit:flags.0?int date:int qts:int = updates.Difference;
+ updates.getDifference#19c2f763 flags:# pts:int pts_limit:flags.1?int pts_total_limit:flags.0?int date:int qts:int qts_limit:flags.2?int = updates.Difference;
```

[`updates.getDifference`](../../method/updates.getDifference/README.md)

### Removed 1

```diff
- messages.getAllChats#875f74be except_ids:Vector<long> = messages.Chats;
```

## Constructors `+6 ~6 -3`

### Added 6

```diff
+ inputPrivacyKeyAbout#3823cc40 = InputPrivacyKey;
+ messagePeerVote#b6cc2d5c peer:Peer option:bytes date:int = MessagePeerVote;
+ messagePeerVoteInputOption#74cda504 peer:Peer date:int = MessagePeerVote;
+ messagePeerVoteMultiple#4628f6e6 peer:Peer options:Vector<bytes> date:int = MessagePeerVote;
+ privacyKeyAbout#a486b761 = PrivacyKey;
+ sponsoredWebPage#3db8ec63 flags:# url:string site_name:string photo:flags.0?Photo = SponsoredWebPage;
```

[`inputPrivacyKeyAbout`](../../constructor/inputPrivacyKeyAbout/README.md) , [`messagePeerVote`](../../constructor/messagePeerVote/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`messagePeerVoteMultiple`](../../constructor/messagePeerVoteMultiple/README.md) , [`privacyKeyAbout`](../../constructor/privacyKeyAbout/README.md)

### Changed 6

```diff
- autoDownloadSettings#8efab953 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true photo_size_max:int video_size_max:long file_size_max:long video_upload_maxbitrate:int = AutoDownloadSettings;
+ autoDownloadSettings#baa57628 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true photo_size_max:int video_size_max:long file_size_max:long video_upload_maxbitrate:int small_queue_active_operations_max:int large_queue_active_operations_max:int = AutoDownloadSettings;
- messagePeerReaction#8c79b63c flags:# big:flags.0?true unread:flags.1?true peer_id:Peer date:int reaction:Reaction = MessagePeerReaction;
+ messagePeerReaction#8c79b63c flags:# big:flags.0?true unread:flags.1?true my:flags.2?true peer_id:Peer date:int reaction:Reaction = MessagePeerReaction;
- messages.votesList#823f649 flags:# count:int votes:Vector<MessageUserVote> users:Vector<User> next_offset:flags.0?string = messages.VotesList;
+ messages.votesList#4899484e flags:# count:int votes:Vector<MessagePeerVote> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = messages.VotesList;
- pollResults#dcb82ea3 flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<long> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> = PollResults;
+ pollResults#7adf2420 flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<Peer> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> = PollResults;
- sponsoredMessage#fc25b828 flags:# recommended:flags.5?true show_peer_photo:flags.6?true random_id:bytes from_id:flags.3?Peer chat_invite:flags.4?ChatInvite chat_invite_hash:flags.4?string channel_post:flags.2?int start_param:flags.0?string message:string entities:flags.1?Vector<MessageEntity> sponsor_info:flags.7?string additional_info:flags.8?string = SponsoredMessage;
+ sponsoredMessage#daafff6b flags:# recommended:flags.5?true show_peer_photo:flags.6?true random_id:bytes from_id:flags.3?Peer chat_invite:flags.4?ChatInvite chat_invite_hash:flags.4?string channel_post:flags.2?int start_param:flags.0?string webpage:flags.9?SponsoredWebPage message:string entities:flags.1?Vector<MessageEntity> sponsor_info:flags.7?string additional_info:flags.8?string = SponsoredMessage;
- updateMessagePollVote#106395c9 poll_id:long user_id:long options:Vector<bytes> qts:int = Update;
+ updateMessagePollVote#24f40e77 poll_id:long peer:Peer options:Vector<bytes> qts:int = Update;
```

[`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) , [`messages.votesList`](../../constructor/messages.votesList/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) , [`updateMessagePollVote`](../../constructor/updateMessagePollVote/README.md)

### Removed 3

```diff
- messageUserVote#34d247b4 user_id:long option:bytes date:int = MessageUserVote;
- messageUserVoteInputOption#3ca5b0ec user_id:long date:int = MessageUserVote;
- messageUserVoteMultiple#8a65e557 user_id:long options:Vector<bytes> date:int = MessageUserVote;
```

## Types `+2 -1`

### Added 2

`SponsoredWebPage`

[`MessagePeerVote`](../../type/MessagePeerVote/README.md)

### Removed 1

`MessageUserVote`
