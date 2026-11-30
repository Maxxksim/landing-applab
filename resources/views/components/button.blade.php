<button {{ $attributes->merge(['class' => 'bg-[#2500f9] rounded-[29px] w-[170px] h-[58px] font-bold text-white hover:bg-blue-500 hover:drop-shadow-md hover:drop-shadow-purple-300 focus-visible:bg-blue-500 focus-visible:drop-shadow-md focus-visible:drop-shadow-purple-300 cursor-pointer ']) }}>
    {{ $slot }}
</button>