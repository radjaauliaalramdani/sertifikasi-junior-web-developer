"use client";

import Link from "next/link";
import { Button } from "@/components/ui/button";
import { RefreshCw, Home } from "lucide-react";
import { motion } from "framer-motion";
import { ScrambleDigit } from "@/components/ui/scramble-digit";

interface ServerErrorContentProps {
  isDashboard?: boolean;
}

export function ServerErrorContent({ isDashboard = false }: ServerErrorContentProps) {
  return (
    <div className={`w-full bg-gray-50/50 flex flex-col items-center justify-center p-6 relative overflow-hidden font-sans ${isDashboard ? "h-full min-h-[80vh] rounded-xl border border-dashed border-gray-200" : "min-h-screen"}`}>
        {/* Subtle Grid Background */}
        <div className="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]" />

      <motion.div 
        initial={{ y: 20, opacity: 0 }}
        animate={{ y: 0, opacity: 1 }}
        transition={{ duration: 0.4, ease: "easeOut" }}
        className="w-full max-w-md text-center relative z-10 flex flex-col items-center bg-white border border-gray-200 shadow-xl shadow-gray-200/50 rounded-2xl p-8 sm:p-10"
      >
        {/* Boxed Numbers */}
        <div className="flex gap-3 sm:gap-4 mb-8">
            {['5', '0', '0'].map((digit, i) => (
                <div key={i} className="w-16 h-20 sm:w-20 sm:h-24 bg-white rounded-lg border border-gray-200 shadow-sm flex items-center justify-center relative overflow-hidden">
                    <span className="text-4xl sm:text-5xl font-mono font-bold text-red-600">
                        <ScrambleDigit digit={digit} delay={i * 150} />
                    </span>
                </div>
            ))}
        </div>

        <div className="space-y-4 flex flex-col items-center w-full">
            <h2 className="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">
                Terjadi Kesalahan Internal
            </h2>
            
            <p className="text-gray-500 text-sm sm:text-base font-normal max-w-sm mx-auto leading-relaxed">
                Maaf, terjadi kesalahan pada sistem kami. Tim teknis sedang bekerja untuk memperbaikinya.
            </p>

            <div className="pt-4 flex w-full gap-3">
                 <Button 
                    onClick={() => window.location.reload()}
                    className="flex-1 h-10 rounded-lg bg-red-600 hover:bg-red-700 text-white font-medium shadow-sm transition-all"
                >
                    <RefreshCw className="mr-2 h-4 w-4" />
                    Muat Ulang
                </Button>
                
                 <Link href={isDashboard ? "/dashboard" : "/login"} passHref className="flex-1">
                    <Button variant="outline" className="w-full h-10 rounded-lg border-gray-200 hover:bg-gray-50 hover:text-gray-900 text-gray-700 font-medium transition-all">
                        <Home className="mr-2 h-4 w-4" />
                        {isDashboard ? "Dashboard" : "Beranda"}
                    </Button>
                </Link>
            </div>
        </div>
      </motion.div>
      
       <div className="absolute bottom-6 text-center">
            <p className="text-[10px] text-gray-400 font-medium font-mono">CODE: 500_SERVER_ERROR</p>
        </div>
    </div>
  );
}
